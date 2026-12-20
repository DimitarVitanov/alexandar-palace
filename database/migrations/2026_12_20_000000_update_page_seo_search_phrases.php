<?php

use App\Models\Page;
use App\Support\SeoPages;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * English and Macedonian SEO titles/descriptions with the phrases people search
 * for ("hotel in Skopje", "хотел во Скопје", "сместување во Скопје", "конгресна
 * сала", "свадбена сала", "тениски терени"...), from the SeoPages registry.
 * Only empty values and earlier defaults (previous registry values, PageSeeder
 * values) are replaced; anything edited in Admin → SEO is kept.
 */
return new class extends Migration
{
    /**
     * Earlier default values per page and column (any language).
     */
    private const PREVIOUS = [
        'home' => [
            'meta_title' => [
                'Alexandar Palace - Luxury Hotel & Spa in Skopje', 'Александар Палас - Луксузен хотел и спа во Скопје',
                'Alexandar Palace - Luxury Hotel', 'Александар Палас - Луксузен Хотел',
            ],
            'meta_description' => [
                'Luxury hotel in Skopje with elegant rooms and suites, spa and indoor pool, à la carte restaurant, tennis courts and one of the largest congress centers in Macedonia.',
                'Луксузен хотел во Скопје со елегантни соби и апартмани, спа и затворен базен, à la carte ресторан, тениски терени и еден од најголемите конгресни центри во Македонија.',
                'A unique luxury hotel experience.', 'Уникатно луксузно хотелско искуство.',
            ],
        ],
        'about' => [
            'meta_title' => ['About Us', 'За нас', 'About Us - Alexandar Palace', 'За Нас - Александар Палас'],
            'meta_description' => [
                'Запознајте го Александар Палас во Скопје: нашата приказна, рафинирани соби и апартмани, велнес, ресторани, простори за настани и гостопримство поради кое гостите се враќаат.',
                'Learn more about Alexandar Palace.', 'Дознајте повеќе за Александар Палас.',
            ],
        ],
        'rooms' => [
            'meta_title' => ['Rooms & Suites', 'Соби и апартмани'],
            'meta_description' => [
                'Discover our luxury rooms and suites at Alexandar Palace. Experience comfort and elegance with world-class amenities.',
                'Откријте ги луксузните соби и апартмани во хотелот Александар Палас во Скопје – удобност, елеганција и врвни услуги за вашиот престој.',
            ],
        ],
        'restaurant' => [
            'meta_title' => ['À La Carte Restaurant', 'À la carte ресторан', 'Restaurant - Alexandar Palace', 'Ресторан - Александар Палас'],
            'meta_description' => [
                'À la carte restaurant at Alexandar Palace in Skopje: traditional Macedonian flavours and contemporary cuisine. Breakfast from 06:30, kitchen open until 23:00.',
                'Fine dining at Alexandar Palace.', 'Врвна гастрономија во Александар Палас.',
            ],
        ],
        'tennis-restaurant' => [
            'meta_title' => ['Tennis Court Restaurant', 'Ресторан кај тениските терени'],
            'meta_description' => [
                'Enjoy tasty food, great coffee and lovely service at our Tennis Court Restaurant.',
                'Вкусна храна, одлично кафе и пријатна услуга во ресторанот кај тениските терени на хотелот Александар Палас во Скопје.',
            ],
        ],
        'congress-center' => [
            'meta_title' => ['Congress Center', 'Конгресен центар'],
            'meta_description' => [
                'Hotel Aleksandar Palace has established excellent reputation in the organization of business meetings, conferences and banquets. The congress center is one of the largest conference facilities in the country.',
                'Хотел Александар Палас има одлична репутација во организирање деловни средби, конференции и банкети. Конгресниот центар е еден од најголемите во државата.',
            ],
        ],
        'celebrations' => [
            'meta_title' => ['Celebrations & Banquet Hall', 'Свечености и банкет сала'],
            'meta_description' => [
                'Hotel Aleksandar Palace is a leading wedding celebrations venue with capacity up to 750 guests. Perfect for weddings, anniversaries, and special events.',
                'Хотел Александар Палас е водечко место за свадби и прослави со капацитет до 750 гости – идеално за свадби, годишнини и посебни настани.',
            ],
        ],
        'activities' => [
            'meta_title' => ['Activities - Sport & SPA', 'Активности - спорт и спа'],
            'meta_description' => [
                'Tennis courts, basketball courts, football pitch, premium fitness center, and spa services at Aleksandar Palace.',
                'Тениски терени, кошаркарски терени, фудбалско игралиште, премиум фитнес центар и спа услуги во хотелот Александар Палас во Скопје.',
            ],
        ],
        'contacts' => [
            'meta_title' => ['Contact Us', 'Контакт', 'Contact Us - Alexandar Palace', 'Контакт - Александар Палас'],
        ],
        'booking' => [
            'meta_title' => ['Request a Reservation', 'Барање за резервација'],
        ],
    ];

    private const KEYS = ['meta_title' => 'title', 'meta_description' => 'description'];

    public function up(): void
    {
        foreach (self::PREVIOUS as $slug => $columns) {
            $page = Page::query()->where('slug', $slug)->first();
            $definition = SeoPages::get($slug);

            if (! $page || ! $definition) {
                continue;
            }

            $changes = [];

            foreach ($columns as $column => $previous) {
                $values = $page->getTranslations($column);
                $before = $values;

                foreach ($definition[self::KEYS[$column]] ?? [] as $locale => $text) {
                    $current = trim((string) ($values[$locale] ?? ''));

                    if ($current === '' || in_array($current, $previous, true)) {
                        $values[$locale] = $text;
                    }
                }

                if ($values !== $before) {
                    $changes[$column] = json_encode($values, JSON_UNESCAPED_UNICODE);
                }
            }

            if ($changes) {
                DB::table('pages')->where('id', $page->id)->update($changes);
            }
        }
    }

    public function down(): void
    {
        // Data-only migration; nothing to undo.
    }
};
