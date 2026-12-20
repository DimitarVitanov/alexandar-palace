<?php

namespace Tests\Feature\Admin;

use App\Models\GalleryItem;
use App\Models\MenuCategory;
use App\Models\Room;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

class ContentFormsTest extends AdminTestCase
{
    public function test_gallery_saves_sort_order_and_all_locales(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/gallery', [
            'image' => '/assets/paradise/uploads/2026/12/pool-abc123.jpg',
            'category' => 'Pool',
            'title' => $this->allLocales('Pool'),
            'description' => ['en' => 'Outdoor pool'],
            'sort_order' => 7,
            'is_active' => true,
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/gallery');

        $item = GalleryItem::firstOrFail();
        $this->assertSame(7, $item->sort_order);
        $this->assertSame('uploads/2026/12/pool-abc123.jpg', $item->image);
        $this->assertSame('Pool SR', $item->getTranslation('title', 'sr'));

        $this->actingAs($admin)->put("/admin/gallery/{$item->id}", [
            'image' => 'img/gallery/1.jpg',
            'sort_order' => 2,
            'title' => ['en' => 'Pool'],
            'is_active' => false,
        ])->assertSessionHasNoErrors();

        $this->assertSame(2, $item->fresh()->sort_order);

        $this->actingAs($admin)->post('/admin/gallery', [
            'image' => 'img/x.jpg',
            'sort_order' => 'abc',
        ])->assertSessionHasErrors('sort_order');

        $this->actingAs($admin)->get("/admin/gallery/{$item->id}/edit")->assertInertia(fn (Assert $page) => $page
            ->where('item.sort_order', 2)
            ->where('item.title.en', 'Pool')
            ->where('item.title.sq', '')
        );
    }

    public function test_testimonials_save_photo_date_and_sort_order(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/testimonials', [
            'name' => 'Ana',
            'location' => 'Skopje',
            'photo' => '/assets/paradise/uploads/2026/12/ana.jpg',
            'comment' => 'Wonderful stay',
            'rating' => 4,
            'date' => '2026-05-20',
            'sort_order' => 3,
            'is_active' => true,
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/testimonials');

        $testimonial = Testimonial::firstOrFail();
        $this->assertSame('uploads/2026/12/ana.jpg', $testimonial->photo);
        $this->assertSame('2026-05-20', $testimonial->date->toDateString());
        $this->assertSame(3, $testimonial->sort_order);

        $this->actingAs($admin)->get("/admin/testimonials/{$testimonial->id}/edit")->assertInertia(fn (Assert $page) => $page
            ->where('testimonial.date', '2026-05-20')
            ->where('testimonial.photo', 'uploads/2026/12/ana.jpg')
        );

        $this->actingAs($admin)->post('/admin/testimonials', [
            'name' => 'Bad',
            'comment' => 'x',
            'rating' => 9,
            'date' => 'not-a-date',
        ])->assertSessionHasErrors(['rating', 'date']);
    }

    public function test_rooms_admin_saves_seo_fields_in_all_locales(): void
    {
        $room = Room::factory()->create(['slug' => 'deluxe']);

        $this->actingAs($this->admin())->put('/admin/rooms/deluxe', [
            'name' => $this->allLocales('Deluxe'),
            'short_description' => ['en' => 'Short'],
            'description' => ['en' => 'Long'],
            'meta_title' => ['en' => 'Deluxe room Skopje', 'tr' => 'Deluxe oda'],
            'meta_description' => ['en' => 'Deluxe desc'],
            'meta_keywords' => ['en' => 'deluxe, skopje'],
            'price_per_night' => 120,
            'quantity' => 4,
            'max_guests' => 2,
            'featured_image' => '/assets/paradise/uploads/2026/12/deluxe.jpg',
            'gallery_images' => ['img/rooms/1.jpg', '', '/assets/paradise/img/rooms/2.jpg'],
            'is_active' => true,
            'is_featured' => false,
        ])->assertSessionHasNoErrors();

        $room->refresh();
        $this->assertSame('Deluxe oda', $room->getTranslation('meta_title', 'tr'));
        $this->assertSame('deluxe, skopje', $room->getTranslation('meta_keywords', 'en'));
        $this->assertSame('Deluxe SQ', $room->getTranslation('name', 'sq'));
        $this->assertSame('uploads/2026/12/deluxe.jpg', $room->featured_image);
        $this->assertSame(['img/rooms/1.jpg', 'img/rooms/2.jpg'], $room->gallery_images);

        $this->actingAs($this->admin())->get('/admin/rooms/deluxe/edit')->assertInertia(fn (Assert $page) => $page
            ->where('room.meta_title.tr', 'Deluxe oda')
            ->where('room.meta_keywords.en', 'deluxe, skopje')
            ->where('room.name.mk', 'Deluxe MK')
        );
    }

    public function test_menu_category_accepts_all_locales(): void
    {
        $this->actingAs($this->admin())->post('/admin/menu/categories', [
            'name' => $this->allLocales('Starters'),
            'banner_title' => ['en' => 'Our starters', 'sq' => 'Antipastat'],
            'banner_image' => '/assets/paradise/uploads/2026/12/starters.jpg',
            'is_active' => true,
        ])->assertSessionHasNoErrors();

        $category = MenuCategory::firstOrFail();
        $this->assertSame('Starters SR', $category->name['sr']);
        $this->assertSame('Antipastat', $category->banner_title['sq']);
        $this->assertSame('uploads/2026/12/starters.jpg', $category->banner_image);
        $this->assertSame('starters-en', $category->slug);

        $this->actingAs($this->admin())->post("/admin/menu/categories/{$category->id}/items", [
            'name' => ['mk' => 'Без англиски'],
            'price' => 100,
        ])->assertSessionHasErrors('name.en');
    }

    public function test_admin_cannot_delete_or_demote_themselves(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)->put("/admin/users/{$admin->id}", [
            'name' => 'Me',
            'email' => $admin->email,
            'is_admin' => false,
        ])->assertSessionHasNoErrors();
        $this->assertTrue($admin->fresh()->is_admin);

        $other = User::factory()->create();
        $this->actingAs($admin)->delete("/admin/users/{$other->id}")->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $other->id]);
    }

    public function test_homepage_upload_endpoint_was_removed(): void
    {
        $this->assertFalse(Route::has('admin.homepage.upload'));
        $this->assertTrue(Route::has('admin.media.upload'));
    }
}
