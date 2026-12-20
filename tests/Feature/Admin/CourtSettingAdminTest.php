<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\TennisBookingController;
use App\Http\Controllers\Admin\TennisCourtController;
use App\Models\CourtSetting;
use App\Models\TennisCourtBooking;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\AssertionFailedError;
use Tests\Feature\Reservations\ReservationTestCase;

class CourtSettingAdminTest extends ReservationTestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->admin();
    }

    protected function payload(array $overrides = []): array
    {
        return array_replace_recursive([
            'court_type' => 'tennis',
            'court_number' => 7,
            'name' => 'Tennis Court C',
            'name_translations' => ['en' => 'Tennis Court C', 'mk' => 'Тенис Терен Ц'],
            'description' => 'Clay',
            'image' => 'img/courts/tennis-court.svg',
            'slot_duration' => 60,
            'available_slots' => ['18:00', '08:00', '09:00'],
            'capacity' => 1,
            'max_players' => 4,
            'price_options' => [[
                'key' => 'standard',
                'label' => ['en' => 'Standard', 'mk' => 'Стандардно'],
                'units' => 1,
                'bands' => [
                    ['until' => '15:00', 'price' => 400],
                    ['until' => null, 'price' => 550],
                ],
            ]],
            'blocked_dates' => [$this->date(9), $this->date(2)],
            'is_active' => true,
            'sort_order' => 3,
        ], $overrides);
    }

    public function test_index_create_and_edit_pages_render(): void
    {
        $court = CourtSetting::factory()->create();

        $this->actingAs($this->admin)->get('/admin/court-settings')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/CourtSettings/Index')->has('courts'));
        $this->actingAs($this->admin)->get('/admin/court-settings/create')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/CourtSettings/Form')->where('court', null));
        $this->actingAs($this->admin)->get("/admin/court-settings/{$court->id}/edit")->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/CourtSettings/Form')->where('court.id', $court->id));

        $this->assertTrue(Route::has('admin.court-settings.index'));
    }

    public function test_the_old_tennis_court_admin_is_gone(): void
    {
        $this->assertFalse(Route::has('admin.tennis.courts.index'));
        $this->assertFalse(class_exists(TennisCourtController::class));
        $this->assertFalse(class_exists(TennisBookingController::class));

        // old menu link still lands on the new screen
        $this->actingAs($this->admin)->get('/admin/tennis/courts')->assertRedirect('/admin/court-settings');
    }

    public function test_store_normalises_and_saves_a_court(): void
    {
        $this->actingAs($this->admin)->post('/admin/court-settings', $this->payload())
            ->assertRedirect('/admin/court-settings')->assertSessionHasNoErrors();

        $court = CourtSetting::where('court_number', 7)->sole();
        $this->assertSame(['08:00', '09:00', '18:00'], $court->available_slots);
        $this->assertSame([$this->date(2), $this->date(9)], $court->blocked_dates);
        $this->assertEquals(400, (float) $court->price_per_slot);
        $this->assertSame(3, $court->sort_order);
        $this->assertSame(['en' => 'Tennis Court C', 'mk' => 'Тенис Терен Ц'], $court->name_translations);

        // The public flow uses the new court immediately
        $this->assertEquals(950, $court->calculatePrice('14:00', '16:00')['total']);
        $this->getJson('/activities/available-slots?court_type=tennis&court_number=7&date='.$this->date(2))
            ->assertJson(['slots' => []]);
        $this->getJson('/activities/available-slots?court_type=tennis&court_number=7&date='.$this->date(3))
            ->assertJson(['slots' => ['08:00', '09:00', '18:00']]);
    }

    public function test_store_validation(): void
    {
        CourtSetting::factory()->create(['court_type' => 'tennis', 'court_number' => 7]);

        $cases = [
            'duplicate court number' => [[], 'court_number'],
            'unknown type' => [['court_type' => 'golf', 'court_number' => 8], 'court_type'],
            'no slots' => [['court_number' => 8, 'available_slots' => []], 'available_slots'],
            'bad slot' => [['court_number' => 8, 'available_slots' => ['25:00']], 'available_slots.0'],
            'units above capacity' => [['court_number' => 8, 'price_options' => [['units' => 2]]], 'price_options.0.units'],
            'negative price' => [['court_number' => 8, 'price_options' => [['bands' => [1 => ['price' => -5]]]]], 'price_options.0.bands.1.price'],
            'last band not open ended' => [['court_number' => 8, 'price_options' => [['bands' => [1 => ['until' => '20:00']]]]], 'price_options.0.bands.1.until'],
            'bands out of order' => [['court_number' => 8, 'price_options' => [['bands' => [
                ['until' => '15:00', 'price' => 1], ['until' => '12:00', 'price' => 1], ['until' => null, 'price' => 1],
            ]]]], 'price_options.0.bands.1.until'],
            'bad blocked date' => [['court_number' => 8, 'blocked_dates' => ['next friday']], 'blocked_dates.0'],
        ];

        foreach ($cases as $label => [$overrides, $field]) {
            $payload = $this->payload($overrides);
            if (isset($overrides['available_slots'])) {
                $payload['available_slots'] = $overrides['available_slots'];
            }
            if ($label === 'bands out of order') {
                $payload['price_options'][0]['bands'] = $overrides['price_options'][0]['bands'];
            }

            $response = $this->actingAs($this->admin)->post('/admin/court-settings', $payload);

            try {
                $response->assertSessionHasErrors($field);
            } catch (AssertionFailedError $e) {
                $this->fail("Case [{$label}]: ".$e->getMessage());
            }
        }

        $this->assertSame(1, CourtSetting::where('court_type', 'tennis')->where('court_number', '>=', 7)->count());
    }

    public function test_update_prices_slots_capacity_and_activation(): void
    {
        $court = CourtSetting::factory()->create(['court_number' => 7]);

        $this->actingAs($this->admin)->put("/admin/court-settings/{$court->id}", $this->payload([
            'capacity' => 2,
            'is_active' => false,
            'price_options' => [['units' => 2, 'bands' => [['until' => '15:00', 'price' => 300]]]],
        ]))->assertRedirect('/admin/court-settings')->assertSessionHasNoErrors();

        $court->refresh();
        $this->assertSame(2, $court->capacity);
        $this->assertFalse($court->is_active);
        $this->assertSame(2, $court->price_options[0]['units']);
        $this->assertEquals(300, $court->price_options[0]['bands'][0]['price']);

        // inactive courts are not offered publicly
        $this->getJson('/activities/available-slots?court_type=tennis&court_number=7&date='.$this->date(3))
            ->assertJson(['slots' => []]);
    }

    public function test_type_and_number_are_locked_once_bookings_exist(): void
    {
        $court = CourtSetting::factory()->create(['court_number' => 7]);
        TennisCourtBooking::factory()->forCourt($court)->create();

        $this->actingAs($this->admin)->put("/admin/court-settings/{$court->id}", $this->payload(['court_number' => 9]))
            ->assertSessionHasErrors('court_number');
        $this->assertSame(7, $court->fresh()->court_number);

        $this->actingAs($this->admin)->put("/admin/court-settings/{$court->id}", $this->payload(['max_players' => 6]))
            ->assertSessionHasNoErrors();
        $this->assertSame(6, $court->fresh()->max_players);
    }

    public function test_delete_is_refused_while_upcoming_bookings_exist(): void
    {
        $court = CourtSetting::factory()->create();
        $booking = TennisCourtBooking::factory()->forCourt($court)->create(['booking_date' => $this->date(3)]);

        $this->actingAs($this->admin)->delete("/admin/court-settings/{$court->id}")->assertSessionHas('error');
        $this->assertModelExists($court);

        $booking->update(['status' => 'cancelled']);

        $this->actingAs($this->admin)->delete("/admin/court-settings/{$court->id}")->assertRedirect('/admin/court-settings');
        $this->assertModelMissing($court);
    }
}
