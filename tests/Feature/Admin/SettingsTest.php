<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Services\SiteSettings;
use Inertia\Testing\AssertableInertia as Assert;

class SettingsTest extends AdminTestCase
{
    public function test_settings_round_trip_strings_maps_booleans_and_images(): void
    {
        Setting::create(['key' => 'phone', 'value' => '+389 2 123 4567', 'type' => 'text', 'group' => 'contact', 'label' => ['en' => 'Phone']]);
        Setting::create(['key' => 'site_name', 'value' => ['en' => 'Old', 'mk' => 'Стар'], 'type' => 'bilingual', 'group' => 'general', 'label' => ['en' => 'Site Name']]);
        Setting::create(['key' => 'send_booking_notifications', 'value' => '1', 'type' => 'text', 'group' => 'notifications', 'label' => ['en' => 'Send']]);

        $response = $this->actingAs($this->admin())->put('/admin/settings', [
            'settings' => [
                'phone' => '+389 (2) 3092 392',
                'site_name' => $this->allLocales('Palace'),
                'send_booking_notifications' => false,
                'logo' => '/assets/paradise/uploads/2026/12/logo-abc123.png',
                'email' => 'info@aleksandarpalace.com.mk',
                'star_rating' => '4',
                'unknown_key_is_ignored' => 'x',
            ],
        ]);

        $response->assertRedirect()->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertSame('+389 (2) 3092 392', Setting::where('key', 'phone')->first()->value);
        $this->assertSame($this->allLocales('Palace'), Setting::where('key', 'site_name')->first()->value);
        $this->assertFalse(Setting::where('key', 'send_booking_notifications')->first()->value);
        // Image paths are stored relative to /assets/paradise
        $this->assertSame('uploads/2026/12/logo-abc123.png', Setting::where('key', 'logo')->first()->value);
        // Known keys missing from the DB are created with their metadata
        $email = Setting::where('key', 'email')->first();
        $this->assertSame('info@aleksandarpalace.com.mk', $email->value);
        $this->assertSame('contact', $email->group);
        $this->assertSame('4', Setting::where('key', 'star_rating')->first()->value);
        $this->assertDatabaseMissing('settings', ['key' => 'unknown_key_is_ignored']);

        // Values come back through the admin screen unchanged (round trip)
        $this->actingAs($this->admin())->get('/admin/settings')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Settings/Index')
            ->where('groups', function ($groups) {
                $settings = collect($groups)->flatMap(fn ($group) => $group['settings'])->keyBy('key');

                return $settings['phone']['value'] === '+389 (2) 3092 392'
                    && $settings['site_name']['type'] === 'translatable'
                    && $settings['site_name']['value']['sq'] === 'Palace SQ'
                    && $settings['send_booking_notifications']['type'] === 'boolean'
                    && $settings['send_booking_notifications']['value'] === false
                    && $settings['logo']['type'] === 'image';
            })
        );
    }

    public function test_legacy_textarea_setting_holding_a_locale_map_is_edited_as_translatable(): void
    {
        // Used to render "[object Object]" in a plain textarea.
        Setting::create([
            'key' => 'default_meta_description',
            'value' => ['en' => 'Luxury hotel', 'mk' => 'Луксузен хотел'],
            'type' => 'textarea',
            'group' => 'seo',
            'label' => ['en' => 'Default Meta Description'],
        ]);

        $this->actingAs($this->admin())->get('/admin/settings')->assertInertia(fn (Assert $page) => $page
            ->where('groups', function ($groups) {
                $setting = collect($groups)->flatMap(fn ($group) => $group['settings'])->firstWhere('key', 'default_meta_description');

                return $setting['type'] === 'translatable_textarea'
                    && is_array($setting['value'])
                    && $setting['value']['en'] === 'Luxury hotel'
                    && array_keys($setting['value']) === ['en', 'mk', 'sr', 'tr', 'sq'];
            })
        );

        $this->actingAs($this->admin())->put('/admin/settings', [
            'settings' => ['default_meta_description' => ['en' => 'New EN', 'tr' => 'Yeni']],
        ])->assertSessionHasNoErrors();

        $value = Setting::where('key', 'default_meta_description')->first()->value;
        $this->assertSame('New EN', $value['en']);
        $this->assertSame('Yeni', $value['tr']);
        $this->assertSame('', $value['mk']);
    }

    public function test_settings_are_validated_per_type(): void
    {
        $this->actingAs($this->admin())->put('/admin/settings', [
            'settings' => [
                'email' => 'not-an-email',
                'facebook_url' => 'javascript:alert(1)',
                'star_rating' => '9',
            ],
        ])->assertSessionHasErrors(['settings.email', 'settings.facebook_url', 'settings.star_rating']);

        $this->assertDatabaseMissing('settings', ['key' => 'email']);
    }

    public function test_saving_settings_flushes_the_public_payload_cache(): void
    {
        $settings = app(SiteSettings::class);
        $this->assertSame('+389 (2) 3092 392', $settings->publicPayload('en')['contact']['phone']);

        $this->actingAs($this->admin())->put('/admin/settings', [
            'settings' => ['phone' => '+389 2 000 000'],
        ])->assertSessionHasNoErrors();

        $this->assertSame('+389 2 000 000', $settings->publicPayload('en')['contact']['phone']);
        $this->assertSame('tel:+3892000000', $settings->publicPayload('en')['contact']['phone_href']);
    }

    public function test_real_map_and_social_urls_pass_validation(): void
    {
        $defaults = SiteSettings::definitions();

        $this->actingAs($this->admin())->put('/admin/settings', [
            'settings' => [
                'map_embed_url' => $defaults['map_embed_url']['default'],
                'map_url' => $defaults['map_url']['default'],
                'instagram_url' => 'https://www.instagram.com/hotelaleksandarpalace/',
                'twitter_url' => '',
            ],
        ])->assertSessionHasNoErrors();

        $this->assertStringContainsString('!1m18!1m12', Setting::where('key', 'map_embed_url')->value('value'));
        $this->assertSame('', Setting::where('key', 'twitter_url')->first()->value);
    }

    public function test_guests_cannot_update_settings(): void
    {
        $this->put('/admin/settings', ['settings' => ['phone' => 'x']])->assertRedirect('/login');
        $this->actingAs($this->nonAdmin())->put('/admin/settings', ['settings' => ['phone' => 'x']])->assertRedirect('/');
        $this->assertDatabaseMissing('settings', ['key' => 'phone']);
    }
}
