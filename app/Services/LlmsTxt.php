<?php

namespace App\Services;

use App\Support\Locales;
use Illuminate\Support\Facades\Cache;

/**
 * /llms.txt (https://llmstxt.org): a Markdown overview of the hotel for AI
 * assistants, in English and Macedonian. Generated from the database, the SEO
 * texts (Admin -> SEO) and Admin -> Settings via HotelFacts; cached briefly.
 */
class LlmsTxt
{
    public const CACHE_KEY = 'seo.llms_txt';

    public const CACHE_TTL = 600;

    /** The hotel's local language, summarised next to English. */
    private const LOCAL = 'mk';

    public function __construct(private SeoService $seo)
    {
    }

    public function render(): string
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, fn () => $this->build());
    }

    public function build(): string
    {
        $facts = $this->seo->facts();
        $en = Locales::fallback();
        $mk = Locales::isSupported(self::LOCAL) ? self::LOCAL : $en;
        $contact = $facts->contact($en);
        $contactMk = $facts->contact($mk);
        $pages = $facts->pages($en);
        $pagesMk = $facts->pages($mk);
        $hours = $facts->hours($en);

        $lines = ["# {$contact['name']}", ''];

        foreach (array_unique([$en, $mk]) as $locale) {
            $lines[] = '> '.$this->seo->pageMeta('home', $locale)['description'];
            $lines[] = '>';
        }

        array_pop($lines);
        $lines[] = '';

        $address = $contact['address'].($contactMk['address'] !== $contact['address'] ? " ({$contactMk['address']})" : '');
        $restaurantPhones = implode(', ', array_column($contact['restaurant_phones'], 'number'));
        $checkIn = $this->settingTime('checkin_time');
        $checkOut = $this->settingTime('checkout_time');
        $courts = implode(', ', array_column($facts->courts($en), 'name'));
        $languages = collect(Locales::definitions())
            ->map(fn (array $definition, string $code) => $definition['label'].' ('.($code === $en ? 'default URLs' : "?locale={$code}").')')
            ->implode(', ');

        $lines = [...$lines, ...array_filter([
            '- Names: '.implode(', ', $facts->names()),
            $contact['address'] !== '' ? "- Address: {$address}, {$contact['postal_code']} {$contact['city']}, {$contact['country']}" : null,
            $contact['latitude'] !== '' && $contact['longitude'] !== ''
                ? "- Coordinates: {$contact['latitude']}, {$contact['longitude']}".($contact['map_url'] !== '' ? ' ('.$this->link('Google Maps', $contact['map_url']).')' : '')
                : null,
            $contact['phone'] !== '' ? "- Phone (reception".($contact['reception_hours'] !== '' ? ", {$contact['reception_hours']}" : '')."): {$contact['phone']}" : null,
            $restaurantPhones !== '' ? "- Restaurant reservations: {$restaurantPhones}" : null,
            $contact['email'] !== '' ? "- Email: {$contact['email']}".$this->extraEmails($contact) : null,
            $checkIn || $checkOut ? '- '.implode(', ', array_filter([
                $checkIn ? $facts->label('check_in', $en).' '.$checkIn : null,
                $checkOut ? lcfirst($facts->label('check_out', $en)).' '.$checkOut : null,
            ])) : null,
            ($range = $facts->priceRange()) ? "- Room rates: {$range} per night" : null,
            $courts !== '' ? "- Bookable sport courts: {$courts}" : null,
            $contact['social'] ? '- Social media: '.implode(', ', array_values($contact['social'])) : null,
            "- Website languages: {$languages}",
        ]), ''];

        $lines[] = '## Pages';
        foreach ($pages as $page) {
            $lines[] = '- '.$this->link($page['title'], $page['url']).($page['description'] !== '' ? ": {$page['description']}" : '');
        }

        if ($mk !== $en) {
            $lines[] = '';
            $lines[] = '## Страници на македонски';
            foreach ($pagesMk as $page) {
                $lines[] = '- '.$this->link($page['title'], $page['url']).($page['description'] !== '' ? ": {$page['description']}" : '');
            }
        }

        $rooms = $facts->rooms($en);
        if ($rooms) {
            $roomsMk = collect($facts->rooms($mk))->keyBy('id');
            $lines[] = '';
            $lines[] = '## Rooms and suites';
            foreach ($rooms as $room) {
                $local = $roomsMk->get($room['id']);
                $lines[] = '- '.$this->link($room['name'], $room['url']).($room['summary'] !== '' ? ": {$room['summary']}" : '')
                    .($local && $mk !== $en ? ' — '.$this->link($local['name'], $local['url']) : '');
            }
        }

        if ($hours) {
            $lines[] = '';
            $lines[] = '## Opening hours';
            foreach ($hours as $row) {
                $lines[] = "- {$row['label']}: {$row['value']}";
            }
        }

        $news = $facts->news($en);
        if ($news) {
            $lines[] = '';
            $lines[] = '## News';
            foreach ($news as $article) {
                $lines[] = '- '.$this->link($article['title'], $article['url']).($article['date'] ? " ({$article['date']})" : '').($article['excerpt'] !== '' ? ": {$article['excerpt']}" : '');
            }
        }

        $lines[] = '';
        $lines[] = '## Optional';
        $lines[] = '- '.$this->link('Sitemap', url('/sitemap.xml')).': every page in all languages, with hreflang alternates';

        return implode("\n", $lines)."\n";
    }

    private function link(string $text, string $url): string
    {
        return '['.str_replace(['[', ']'], ['(', ')'], $text).']('.str_replace([' ', ')'], ['%20', '%29'], $url).')';
    }

    private function extraEmails(array $contact): string
    {
        $extra = array_filter([
            'sales' => $contact['email_sales'] ?? '',
            'spa' => $contact['email_spa'] ?? '',
        ], fn ($email) => $email !== '' && $email !== $contact['email']);

        return $extra ? ' ('.collect($extra)->map(fn ($email, $label) => "{$label}: {$email}")->implode(', ').')' : '';
    }

    private function settingTime(string $key): ?string
    {
        $value = trim((string) app(SiteSettings::class)->get($key, ''));

        return $value !== '' ? $value : null;
    }
}
