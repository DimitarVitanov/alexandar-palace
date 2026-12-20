<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use Inertia\Testing\AssertableInertia as Assert;

class NewsAdminTest extends AdminTestCase
{
    private function payload(array $overrides = []): array
    {
        return array_replace([
            'slug' => 'summer-terrace-opening',
            'title' => $this->allLocales('Summer terrace'),
            'excerpt' => ['en' => 'Short EN', 'mk' => 'Кратко'],
            'content' => ['en' => 'Body EN'],
            'meta_title' => ['en' => 'Terrace SEO', 'sr' => 'Terasa SEO'],
            'meta_description' => ['en' => 'Terrace description'],
            'meta_keywords' => ['en' => 'terrace, summer'],
            'category' => 'Events',
            'featured_image' => '/assets/paradise/uploads/2026/12/terrace-a1b2c3.jpg',
            'published_at' => '2026-06-01',
            'is_active' => true,
            'is_featured' => true, // not a column: must be ignored
        ], $overrides);
    }

    public function test_full_crud_uses_ids_in_admin_urls(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/news', $this->payload())->assertSessionHasNoErrors()->assertRedirect();

        $news = News::where('slug', 'summer-terrace-opening')->firstOrFail();
        $this->assertSame($this->allLocales('Summer terrace'), $news->getTranslations('title'));
        $this->assertSame('Terasa SEO', $news->getTranslations('meta_title')['sr']);
        $this->assertSame('terrace, summer', $news->getTranslation('meta_keywords', 'en'));
        $this->assertSame('uploads/2026/12/terrace-a1b2c3.jpg', $news->featured_image);
        $this->assertArrayNotHasKey('is_featured', $news->getAttributes());

        // Edit by id (used to 404 because the model binds by slug)
        $this->actingAs($admin)->get("/admin/news/{$news->id}/edit")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/News/Form')
                ->where('news.id', $news->id)
                ->where('news.title.tr', 'Summer terrace TR')
                ->where('news.meta_title.sr', 'Terasa SEO')
                ->where('news.meta_keywords.en', 'terrace, summer')
                ->where('news.published_at', '2026-06-01')
            );

        $this->actingAs($admin)->put("/admin/news/{$news->id}", $this->payload([
            'title' => ['en' => 'Updated EN', 'mk' => 'Ажурирано'],
        ]))->assertSessionHasNoErrors()->assertRedirect();

        $news->refresh();
        $this->assertSame('Updated EN', $news->getTranslation('title', 'en'));
        // Empty locales fall back to English
        $this->assertSame('Updated EN', $news->getTranslation('title', 'sq'));

        $this->actingAs($admin)->delete("/admin/news/{$news->id}")->assertRedirect('/admin/news');
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_slug_urls_no_longer_resolve_in_admin(): void
    {
        $news = News::factory()->create(['slug' => 'some-article']);

        $this->actingAs($this->admin())->get('/admin/news/some-article/edit')->assertNotFound();
        $this->actingAs($this->admin())->get("/admin/news/{$news->id}/edit")->assertOk();
    }

    public function test_public_news_page_still_binds_by_slug(): void
    {
        $news = News::factory()->create(['slug' => 'public-article', 'published_at' => now()->subDay()]);

        $this->get('/news/public-article')->assertOk();
        $this->get("/news/{$news->id}")->assertNotFound();
    }

    public function test_validation(): void
    {
        $admin = $this->admin();
        News::factory()->create(['slug' => 'taken']);

        $this->actingAs($admin)->post('/admin/news', $this->payload([
            'slug' => 'taken',
        ]))->assertSessionHasErrors('slug');

        $this->actingAs($admin)->post('/admin/news', $this->payload([
            'slug' => 'Bad Slug!',
        ]))->assertSessionHasErrors('slug');

        $this->actingAs($admin)->post('/admin/news', $this->payload([
            'title' => ['mk' => 'Само македонски'],
        ]))->assertSessionHasErrors('title.en');

        $this->actingAs($admin)->post('/admin/news', $this->payload([
            'featured_image' => ['not', 'a', 'string'],
        ]))->assertSessionHasErrors('featured_image');
    }

    public function test_index_lists_missing_translations(): void
    {
        News::factory()->create(['title' => ['en' => 'Only English'], 'slug' => 'only-en']);

        $this->actingAs($this->admin())->get('/admin/news')->assertInertia(fn (Assert $page) => $page
            ->component('Admin/News/Index')
            ->where('news.0.title', 'Only English')
            ->where('news.0.missing_locales', ['mk', 'sr', 'tr', 'sq'])
        );
    }
}
