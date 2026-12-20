<?php

namespace Tests\Feature\Admin;

/**
 * Public form errors come in the visitor's language (lang/<locale>/validation.php), English otherwise.
 */
class LocalizedValidationTest extends AdminTestCase
{
    public function test_contact_form_errors_are_in_the_visitors_language(): void
    {
        $this->withSession(['locale' => 'mk', 'locale_set_by_user' => true])
            ->post('/contacts', ['email' => 'not-an-email'])
            ->assertSessionHasErrors([
                'name' => 'Полето име е задолжително.',
                'email' => 'Полето е-пошта мора да биде валидна адреса за е-пошта.',
                'message' => 'Полето порака е задолжително.',
            ]);

        $this->withSession(['locale' => 'sq', 'locale_set_by_user' => true])
            ->post('/contacts', [])
            ->assertSessionHasErrors(['name' => 'Fusha emri është e detyrueshme.']);

        $this->withSession(['locale' => 'en', 'locale_set_by_user' => true])
            ->post('/contacts', [])
            ->assertSessionHasErrors(['name' => 'The name field is required.']);
    }

    public function test_every_locale_file_names_the_same_rules_and_fields(): void
    {
        $mk = require lang_path('mk/validation.php');

        foreach (['sr', 'tr', 'sq'] as $locale) {
            $file = require lang_path("{$locale}/validation.php");
            $this->assertSame(array_keys($mk), array_keys($file), $locale);
            $this->assertSame(array_keys($mk['attributes']), array_keys($file['attributes']), $locale);
        }
    }
}
