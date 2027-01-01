<?php

namespace Tests\Feature\Admin;

use App\Models\Room;
use App\Models\RoomPricing;
use App\Models\User;
use Illuminate\Support\Carbon;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Feature\Reservations\ReservationTestCase;

/**
 * Admin -> Room prices: the price calendar. "Now" is Wednesday 10 June 2026.
 */
class RoomPriceAdminTest extends ReservationTestCase
{
    private function prices(Room $room): array
    {
        return RoomPricing::where('room_id', $room->id)->orderBy('date')->get()
            ->mapWithKeys(fn (RoomPricing $row) => [$row->date->format('Y-m-d') => (float) $row->price])
            ->all();
    }

    public function test_the_price_calendar_shows_standard_and_date_prices(): void
    {
        $room = $this->room(['price_per_night' => 100, 'discounted_price' => 90]);
        RoomPricing::factory()->for($room)->on('2026-06-20', 150)->create();
        RoomPricing::factory()->for($room)->on('2026-06-21', 150)->create();
        RoomPricing::factory()->for($room)->on('2026-06-22', 70)->create();
        RoomPricing::factory()->for($room)->on('2026-06-01', 999)->create(); // past: not listed

        $this->actingAs($this->admin())->get("/admin/room-prices?room_id={$room->id}&start=2026-06-01")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/RoomPrices/Index')
                ->where('selectedRoomId', $room->id)
                ->where('rooms.0.standard_rate', 90)
                ->where('rooms.0.upcoming_prices_count', 3)
                ->where('calendar.9.date', '2026-06-10')
                ->where('calendar.9.price', 90)
                ->where('calendar.9.special', false)
                ->where('calendar.19.price', 150)
                ->where('calendar.19.special', true)
                ->where('calendar.21.price', 70)
                ->has('periods', 2)
                ->where('periods.0', ['date_from' => '2026-06-20', 'date_to' => '2026-06-21', 'price' => 150, 'nights' => 2])
                ->where('periods.1', ['date_from' => '2026-06-22', 'date_to' => '2026-06-22', 'price' => 70, 'nights' => 1]));
    }

    public function test_admin_can_set_a_price_for_a_period(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $other = $this->room(['price_per_night' => 100]);

        $this->actingAs($this->admin())->post("/admin/rooms/{$room->id}/prices", [
            'date_from' => '2026-12-30', 'date_to' => '2027-01-02', 'price' => '249.50',
        ])->assertRedirect()->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertSame([
            '2026-12-30' => 249.5,
            '2026-12-31' => 249.5,
            '2027-01-01' => 249.5,
            '2027-01-02' => 249.5,
        ], $this->prices($room));
        $this->assertSame([], $this->prices($other));

        // 30 Dec - 3 Jan: four special nights, the check-out day is free
        $this->assertSame(998.0, $room->priceFor('2026-12-30', '2027-01-03'));
    }

    public function test_saving_again_replaces_the_price_on_the_same_dates_only(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $admin = $this->admin();

        $this->actingAs($admin)->post("/admin/rooms/{$room->id}/prices", ['date_from' => '2026-07-01', 'date_to' => '2026-07-05', 'price' => 150]);
        $this->actingAs($admin)->post("/admin/rooms/{$room->id}/prices", ['date_from' => '2026-07-03', 'date_to' => '2026-07-04', 'price' => 200])
            ->assertSessionHasNoErrors();

        $this->assertSame([
            '2026-07-01' => 150.0,
            '2026-07-02' => 150.0,
            '2026-07-03' => 200.0,
            '2026-07-04' => 200.0,
            '2026-07-05' => 150.0,
        ], $this->prices($room));
    }

    public function test_a_price_can_be_limited_to_days_of_the_week(): void
    {
        $room = $this->room(['price_per_night' => 100]);

        // Fridays and Saturdays of July 2026
        $this->actingAs($this->admin())->post("/admin/rooms/{$room->id}/prices", [
            'date_from' => '2026-07-01', 'date_to' => '2026-07-31', 'price' => 130, 'weekdays' => [5, 6],
        ])->assertSessionHasNoErrors();

        $dates = array_keys($this->prices($room));

        $this->assertSame([
            '2026-07-03', '2026-07-04', '2026-07-10', '2026-07-11', '2026-07-17',
            '2026-07-18', '2026-07-24', '2026-07-25', '2026-07-31',
        ], $dates);

        foreach ($dates as $date) {
            $this->assertContains(Carbon::parse($date)->dayOfWeekIso, [5, 6]);
        }
    }

    public function test_admin_can_go_back_to_the_standard_price(): void
    {
        $room = $this->room(['price_per_night' => 100]);
        $admin = $this->admin();
        $this->actingAs($admin)->post("/admin/rooms/{$room->id}/prices", ['date_from' => '2026-07-01', 'date_to' => '2026-07-07', 'price' => 150]);

        $this->actingAs($admin)->delete("/admin/rooms/{$room->id}/prices", ['date_from' => '2026-07-02', 'date_to' => '2026-07-06'])
            ->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(['2026-07-01' => 150.0, '2026-07-07' => 150.0], $this->prices($room));
        $this->assertSame(100.0, $room->priceFor('2026-07-03', '2026-07-04'));

        // Only Wednesdays
        $this->actingAs($admin)->delete("/admin/rooms/{$room->id}/prices", ['date_from' => '2026-07-01', 'date_to' => '2026-07-31', 'weekdays' => [3]]);

        $this->assertSame(['2026-07-07' => 150.0], $this->prices($room));
    }

    public function test_invalid_prices_and_periods_are_refused(): void
    {
        $room = $this->room();
        $admin = $this->admin();
        $url = "/admin/rooms/{$room->id}/prices";

        $this->actingAs($admin)->post($url, ['date_from' => '2026-07-01', 'date_to' => '2026-07-02', 'price' => 0])->assertSessionHasErrors('price');
        $this->actingAs($admin)->post($url, ['date_from' => '2026-07-01', 'date_to' => '2026-07-02', 'price' => -5])->assertSessionHasErrors('price');
        $this->actingAs($admin)->post($url, ['date_from' => '2026-07-01', 'date_to' => '2026-07-02'])->assertSessionHasErrors('price');
        $this->actingAs($admin)->post($url, ['date_from' => '2026-07-05', 'date_to' => '2026-07-02', 'price' => 100])->assertSessionHasErrors('date_to');
        $this->actingAs($admin)->post($url, ['date_from' => 'soon', 'date_to' => '2026-07-02', 'price' => 100])->assertSessionHasErrors('date_from');
        $this->actingAs($admin)->post($url, ['date_from' => '2026-07-01', 'date_to' => '2029-07-01', 'price' => 100])->assertSessionHasErrors('date_to');
        $this->actingAs($admin)->post($url, ['date_from' => '2026-07-01', 'date_to' => '2026-07-02', 'price' => 100, 'weekdays' => [8]])->assertSessionHasErrors('weekdays.0');
        // 1-2 July 2026 are a Wednesday and a Thursday: no Sunday inside
        $this->actingAs($admin)->post($url, ['date_from' => '2026-07-01', 'date_to' => '2026-07-02', 'price' => 100, 'weekdays' => [7]])->assertSessionHasErrors('weekdays');

        $this->assertSame(0, RoomPricing::count());
    }

    public function test_two_years_can_be_priced_in_one_go(): void
    {
        $room = $this->room();

        $this->actingAs($this->admin())->post("/admin/rooms/{$room->id}/prices", [
            'date_from' => '2026-07-01', 'date_to' => '2028-06-30', 'price' => 120,
        ])->assertSessionHasNoErrors();

        $this->assertSame(731, RoomPricing::count());
    }

    public function test_only_staff_with_the_permission_can_open_or_change_prices(): void
    {
        $room = $this->room();
        $payload = ['date_from' => '2026-07-01', 'date_to' => '2026-07-02', 'price' => 150];

        $receptionist = User::factory()->role('receptionist')->create();
        $this->actingAs($receptionist)->get('/admin/room-prices')->assertForbidden();
        $this->actingAs($receptionist)->post("/admin/rooms/{$room->id}/prices", $payload)->assertForbidden();
        $this->actingAs($receptionist)->delete("/admin/rooms/{$room->id}/prices", $payload)->assertForbidden();
        $this->assertSame(0, RoomPricing::count());

        // The permission on its own
        $pricing = User::factory()->role('custom', ['room_prices.manage'])->create();
        $this->actingAs($pricing)->get('/admin/room-prices')->assertOk();
        $this->actingAs($pricing)->post("/admin/rooms/{$room->id}/prices", $payload)->assertSessionHasNoErrors();
        $this->actingAs($pricing)->get('/admin/rooms')->assertForbidden();
        $this->assertSame(2, RoomPricing::count());

        // Staff who already edit rooms (and their standard price) get it too
        $rooms = User::factory()->role('custom', ['rooms.manage'])->create();
        $this->actingAs($rooms)->get('/admin/room-prices')->assertOk();

        $this->actingAs(User::factory()->role('manager')->create())->get('/admin/room-prices')->assertOk();
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $room = $this->room();

        $this->get('/admin/room-prices')->assertRedirect();
        $this->post("/admin/rooms/{$room->id}/prices", ['date_from' => '2026-07-01', 'date_to' => '2026-07-02', 'price' => 150])->assertRedirect();
        $this->assertSame(0, RoomPricing::count());
    }
}
