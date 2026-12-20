<?php

namespace Tests\Feature\Admin;

use App\Models\Page;
use App\Models\Setting;
use App\Models\Translation;
use App\Services\SiteSettings;
use Database\Seeders\CmsDefaultsSeeder;
use Database\Seeders\CmsSettingsSeeder;

class SiteSettingsTest extends AdminTestCase
{
    public function test_public_payload_has_real_defaults_without_any_db_rows(): void
    {
        $payload = app(SiteSettings::class)->publicPayload('en');

        $this->assertSame([
            'site_name', 'tagline', 'logo', 'logo_sticky', 'default_og_image',
            'contact', 'social', 'hours', 'hotel', 'verification', 'analytics',
        ], array_keys($payload));

        $this->assertSame('+389 (2) 3092 392', $payload['contact']['phone']);
        $this->assertSame('tel:+38923092392', $payload['contact']['phone_href']);
        $this->assertSame('info@aleksandarpalace.com.mk', $payload['contact']['email']);
        $this->assertSame('sales@aleksandarpalace.com.mk', $payload['contact']['email_sales']);
        $this->assertSame('spa@aleksandarpalace.com.mk', $payload['contact']['email_spa']);
        $this->assertSame('Blvd. 8th September No. 15, Skopje, Macedonia', $payload['contact']['address']);
        $this->assertSame(['Blvd. 8th September No. 15', 'Skopje, Macedonia'], $payload['contact']['address_lines']);
        $this->assertSame([
            ['number' => '+389 2 3092-156', 'href' => 'tel:+38923092156'],
            ['number' => '+389 2 3092-167', 'href' => 'tel:+38923092167'],
        ], $payload['contact']['restaurant_phones']);
        $this->assertStringContainsString('google.com/maps/embed', $payload['contact']['map_embed_url']);
        $this->assertSame([
            'facebook' => 'https://www.facebook.com/hotelaleksandarpalace',
            'instagram' => 'https://www.instagram.com/hotelaleksandarpalace/',
        ], $payload['social']);
        $this->assertSame('06:30 – 10:00', $payload['hours']['breakfast']);
        $this->assertSame(asset('assets/paradise/img/logo.png'), $payload['logo']);
        $this->assertSame(asset('assets/paradise/img/logo_sticky.png'), $payload['logo_sticky']);
        $this->assertStringStartsWith('http', $payload['default_og_image']);

        // Internal settings never leak
        $json = json_encode($payload);
        foreach (['admin_notification_emails', 'congress_contact_emails', 'send_booking_notifications'] as $private) {
            $this->assertStringNotContainsString($private, $json);
        }
    }

    public function test_public_payload_is_localized_and_falls_back_to_english(): void
    {
        $settings = app(SiteSettings::class);

        $this->assertSame('Понеделник до Недела 24/7', $settings->publicPayload('mk')['contact']['reception_hours']);
        $this->assertSame('E Hënë deri e Diel 24/7', $settings->publicPayload('sq')['contact']['reception_hours']);
        // No Turkish address defined -> English
        $this->assertSame('Blvd. 8th September No. 15, Skopje, Macedonia', $settings->publicPayload('tr')['contact']['address']);
        $this->assertSame('бул. 8-ми Септември бр. 15, Скопје, Македонија', $settings->publicPayload('mk')['contact']['address']);
        // Unknown locale -> fallback
        $this->assertSame($settings->publicPayload('en'), $settings->publicPayload('xx'));
    }

    public function test_db_values_override_defaults_and_cache_is_flushed_on_save(): void
    {
        $settings = app(SiteSettings::class);
        $this->assertSame('+389 (2) 3092 392', $settings->publicPayload('en')['contact']['phone']);

        Setting::create(['key' => 'phone', 'value' => '+389 2 111 222', 'type' => 'tel', 'group' => 'contact', 'label' => ['en' => 'Phone']]);
        Setting::create(['key' => 'twitter_url', 'value' => 'https://x.com/hotel', 'type' => 'url', 'group' => 'social', 'label' => ['en' => 'X']]);

        $payload = $settings->publicPayload('en');
        $this->assertSame('+389 2 111 222', $payload['contact']['phone']);
        $this->assertSame('https://x.com/hotel', $payload['social']['twitter']);
        $this->assertSame('+389 2 111 222', $settings->get('phone'));
    }

    public function test_settings_seeder_replaces_demo_values_but_keeps_owner_edits(): void
    {
        $demo = fn (string $key, mixed $value, string $type = 'text') => Setting::create([
            'key' => $key, 'value' => $value, 'type' => $type, 'group' => 'contact', 'label' => ['en' => $key, 'mk' => "{$key} мк"],
        ]);

        $demo('phone', '+389 2 123 4567');
        $demo('address', ['en' => 'Baker Street 567, Los Angeles 11023, California - US', 'mk' => 'Бејкер стрит'], 'bilingual');
        $demo('email', 'owner-changed@example.com', 'email');
        $demo('facebook', '#0');
        $demo('default_meta_description', ['en' => 'Luxury', 'mk' => 'Луксуз'], 'textarea');
        $demo('send_booking_notifications', '1');
        $demo('logo', 'img/logo.svg');

        (new CmsSettingsSeeder)->run();
        (new CmsSettingsSeeder)->run(); // idempotent

        $get = fn (string $key) => Setting::where('key', $key)->first();

        $this->assertSame('+389 (2) 3092 392', $get('phone')->value);
        $this->assertSame('Blvd. 8th September No. 15, Skopje, Macedonia', $get('address')->value['en']);
        $this->assertSame('translatable', $get('address')->type);
        $this->assertSame('owner-changed@example.com', $get('email')->value);
        $this->assertNull($get('facebook'));
        $this->assertSame('translatable_textarea', $get('default_meta_description')->type);
        $this->assertSame('Луксуз', $get('default_meta_description')->value['mk']);
        $this->assertTrue($get('send_booking_notifications')->value);
        $this->assertSame('boolean', $get('send_booking_notifications')->type);
        $this->assertSame('img/logo.png', $get('logo')->value);
        // Existing Macedonian label is preserved, English label normalised
        $this->assertSame('phone мк', $get('phone')->getTranslations('label')['mk']);
        $this->assertSame('Main phone (reception)', $get('phone')->getTranslations('label')['en']);

        foreach (array_keys(SiteSettings::definitions()) as $key) {
            $this->assertNotNull($get($key), "Setting {$key} was not created");
        }
    }

    public function test_cms_defaults_seeder_runs_everything(): void
    {
        $this->seed(CmsDefaultsSeeder::class);

        $this->assertGreaterThan(40, Setting::count());
        $this->assertSame(14, Page::count());
        $this->assertGreaterThan(1000, Translation::count());
    }
}
