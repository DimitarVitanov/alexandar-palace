<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Support\PublicAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Testimonials are guest quotes and are stored in the language they were written in
 * (not translated).
 */
class TestimonialController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Testimonials/Index', [
            'testimonials' => Testimonial::query()->orderBy('sort_order')->orderByDesc('date')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Testimonials/Form', [
            'testimonial' => null,
            'nextSortOrder' => (int) Testimonial::query()->max('sort_order') + 1,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Testimonial::create($this->validated($request));

        return redirect()->route('admin.testimonials.index')->with('success', __('Testimonial created successfully.'));
    }

    public function edit(Testimonial $testimonial): Response
    {
        return Inertia::render('Admin/Testimonials/Form', [
            'testimonial' => [
                'id' => $testimonial->id,
                'name' => $testimonial->name,
                'location' => $testimonial->location,
                'photo' => $testimonial->photo,
                'comment' => $testimonial->comment,
                'rating' => (int) $testimonial->rating,
                'date' => $testimonial->date?->toDateString(),
                'is_active' => (bool) $testimonial->is_active,
                'sort_order' => (int) $testimonial->sort_order,
            ],
        ]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($this->validated($request));

        return back()->with('success', __('Testimonial updated successfully.'));
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', __('Testimonial deleted successfully.'));
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'string', 'max:2048'],
            'comment' => ['required', 'string', 'max:5000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['boolean'],
        ]);

        $validated['photo'] = PublicAsset::normalize($validated['photo'] ?? null);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
