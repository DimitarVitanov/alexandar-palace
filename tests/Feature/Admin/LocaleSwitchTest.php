<?php

namespace Tests\Feature\Admin;

class LocaleSwitchTest extends AdminTestCase
{
    public function test_switching_language_drops_a_locale_query_that_would_override_it(): void
    {
        $this->from('/rooms?locale=en&adults=2')->get('/locale/mk')->assertRedirect('/rooms?adults=2');

        $this->assertStringContainsString('<html lang="mk"', $this->get('/rooms?adults=2')->getContent());
    }

    public function test_switching_language_never_redirects_to_another_site(): void
    {
        $this->from('https://evil.example/phish?locale=en')->get('/locale/sr')->assertRedirect('/phish');
    }
}
