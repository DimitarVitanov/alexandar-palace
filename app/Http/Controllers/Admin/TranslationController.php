<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use App\Services\TranslationSync;
use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

/**
 * UI strings (vue-i18n messages) for all configured locales.
 *
 * Rows are stored per (group, key, locale); the admin works per (group, key)
 * and edits every locale on one screen. Empty values are not stored, so the
 * defaults from resources/js/i18n/messages.js apply.
 */
class TranslationController extends Controller
{
    private const PER_PAGE = 30;

    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'group' => ['nullable', 'string', 'max:100'],
            'search' => ['nullable', 'string', 'max:200'],
            'missing' => ['nullable', Rule::in(array_merge(['any'], Locales::all()))],
        ]);

        $query = Translation::query()
            ->select(['group', 'key'])
            ->groupBy('group', 'key')
            ->orderBy('group')
            ->orderBy('key');

        $grammar = $query->getQuery()->getGrammar();
        $groupCol = $grammar->wrap('group');
        $keyCol = $grammar->wrap('key');
        $valueCol = $grammar->wrap('value');
        $localeCol = $grammar->wrap('locale');

        if (! empty($filters['group'])) {
            $query->where('group', $filters['group']);
        }

        if (! empty($filters['search'])) {
            $like = '%'.$filters['search'].'%';
            $query->havingRaw(
                "SUM(CASE WHEN {$keyCol} LIKE ? OR {$valueCol} LIKE ? OR {$groupCol} LIKE ? THEN 1 ELSE 0 END) > 0",
                [$like, $like, $like]
            );
        }

        if (($filters['missing'] ?? null) === 'any') {
            $query->havingRaw(
                "COUNT(DISTINCT CASE WHEN {$valueCol} <> '' THEN {$localeCol} END) < ?",
                [count(Locales::all())]
            );
        } elseif (! empty($filters['missing'])) {
            $query->havingRaw(
                "SUM(CASE WHEN {$localeCol} = ? AND {$valueCol} <> '' THEN 1 ELSE 0 END) = 0",
                [$filters['missing']]
            );
        }

        $pairs = $query->paginate(self::PER_PAGE)->withQueryString();
        $rows = $this->rowsFor(collect($pairs->items()));

        $pairs->setCollection($pairs->getCollection()->map(
            fn (Translation $pair) => $this->presentPair($pair->group, $pair->key, $rows->get($pair->group.'|'.$pair->key, collect()))
        ));

        return Inertia::render('Admin/Translations/Index', [
            'translations' => $pairs,
            'groups' => $this->groups(),
            'stats' => $this->stats(),
            'locales' => Locales::options(),
            'filters' => [
                'group' => $filters['group'] ?? '',
                'search' => $filters['search'] ?? '',
                'missing' => $filters['missing'] ?? '',
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Translations/Create', [
            'groups' => $this->groups(),
            'locales' => Locales::options(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'group' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9_]+$/'],
            'key' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9_.-]+$/'],
        ] + $this->valueRules());

        $exists = Translation::query()
            ->where('group', $validated['group'])
            ->where('key', $validated['key'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['key' => 'This key already exists in the selected group.'])->withInput();
        }

        $this->saveValues($validated['group'], $validated['key'], $validated['values']);

        return redirect()
            ->route('admin.translations.index', ['group' => $validated['group'], 'search' => $validated['key']])
            ->with('success', 'Translation created successfully.');
    }

    public function edit(Request $request, Translation $translation, TranslationSync $sync): Response
    {
        $rows = Translation::query()
            ->where('group', $translation->group)
            ->where('key', $translation->key)
            ->get();

        $previous = url()->previous();
        $indexUrl = route('admin.translations.index');

        return Inertia::render('Admin/Translations/Edit', [
            'translation' => $this->presentPair($translation->group, $translation->key, $rows) + [
                'id' => $translation->id,
            ],
            'defaults' => $sync->defaultsFor($translation->group, $translation->key),
            'locales' => Locales::options(),
            'returnTo' => str_starts_with($previous, $indexUrl) ? $previous : $indexUrl,
        ]);
    }

    public function update(Request $request, Translation $translation): RedirectResponse
    {
        $validated = $request->validate($this->valueRules() + [
            'return_to' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->saveValues($translation->group, $translation->key, $validated['values']);

        $indexUrl = route('admin.translations.index');
        $returnTo = $validated['return_to'] ?? null;

        return redirect()
            ->to($returnTo && str_starts_with($returnTo, $indexUrl) ? $returnTo : $indexUrl)
            ->with('success', "Translation \"{$translation->group}.{$translation->key}\" updated.");
    }

    public function destroy(Translation $translation): RedirectResponse
    {
        Translation::query()
            ->where('group', $translation->group)
            ->where('key', $translation->key)
            ->delete();

        Translation::clearCache();

        return redirect()->route('admin.translations.index')
            ->with('success', 'Translation deleted (all languages). The default text from the code applies again.');
    }

    public function sync(Request $request, TranslationSync $sync): RedirectResponse
    {
        $overwrite = $request->boolean('overwrite');

        try {
            $stats = $sync->sync(null, $overwrite);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.translations.index')->with(
            'success',
            "Defaults synced for all languages: {$stats['created']} added, {$stats['updated']} overwritten, {$stats['unchanged']} unchanged."
        );
    }

    private function valueRules(): array
    {
        $rules = ['values' => ['required', 'array']];

        foreach (Locales::all() as $locale) {
            $rules["values.{$locale}"] = $locale === Locales::fallback()
                ? ['required', 'string', 'max:10000']
                : ['nullable', 'string', 'max:10000'];
        }

        return $rules;
    }

    /**
     * Upsert non-empty values; delete empty ones (so the code default applies).
     */
    private function saveValues(string $group, string $key, array $values): void
    {
        foreach (Locales::all() as $locale) {
            $value = $values[$locale] ?? null;

            if ($value === null || trim((string) $value) === '') {
                Translation::query()
                    ->where('group', $group)
                    ->where('key', $key)
                    ->where('locale', $locale)
                    ->delete();

                continue;
            }

            Translation::updateOrCreate(
                ['group' => $group, 'key' => $key, 'locale' => $locale],
                ['value' => (string) $value]
            );
        }

        Translation::clearCache();
    }

    /**
     * @return Collection<string, Collection<int, Translation>>
     */
    private function rowsFor(Collection $pairs): Collection
    {
        if ($pairs->isEmpty()) {
            return collect();
        }

        return Translation::query()
            ->where(function ($query) use ($pairs) {
                foreach ($pairs as $pair) {
                    $query->orWhere(fn ($q) => $q->where('group', $pair->group)->where('key', $pair->key));
                }
            })
            ->get()
            ->groupBy(fn (Translation $row) => $row->group.'|'.$row->key);
    }

    private function presentPair(string $group, string $key, Collection $rows): array
    {
        $byLocale = $rows->keyBy('locale');
        $values = [];
        $ids = [];

        foreach (Locales::all() as $locale) {
            $row = $byLocale->get($locale);
            $values[$locale] = $row?->value;
            $ids[$locale] = $row?->id;
        }

        $editId = $ids[Locales::fallback()] ?? collect($ids)->filter()->first();

        return [
            'id' => $editId,
            'group' => $group,
            'key' => $key,
            'values' => $values,
            'missing' => array_values(array_filter(
                Locales::all(),
                fn (string $locale) => ($values[$locale] ?? '') === '' || $values[$locale] === null
            )),
        ];
    }

    private function groups(): array
    {
        return Translation::query()
            ->select('group')
            ->distinct()
            ->orderBy('group')
            ->pluck('group')
            ->all();
    }

    /**
     * Completeness per locale: number of keys with a value / total keys.
     */
    private function stats(): array
    {
        $total = Translation::query()->select(['group', 'key'])->groupBy('group', 'key')->get()->count();

        $filled = Translation::query()
            ->where('value', '<>', '')
            ->selectRaw('locale, COUNT(*) as aggregate')
            ->groupBy('locale')
            ->pluck('aggregate', 'locale');

        return collect(Locales::all())->mapWithKeys(fn (string $locale) => [
            $locale => [
                'filled' => (int) ($filled[$locale] ?? 0),
                'total' => $total,
            ],
        ])->all();
    }
}
