<?php

namespace Tests\Feature\Admin;

use App\Mail\BookingCancelled;
use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\AssertionFailedError;
use Tests\Feature\Reservations\ReservationTestCase;

class BookingAdminTest extends ReservationTestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->admin();
    }

    protected function createPayload($room, array $overrides = []): array
    {
        return array_merge([
            'room_id' => $room->id,
            'rooms_count' => 1,
            'name' => 'Petar',
            'last_name' => 'Petrov',
            'email' => 'petar@example.com',
            'phone' => '070',
            'check_in' => $this->date(3),
            'check_out' => $this->date(5),
            'adults' => 1,
            'children' => 0,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ], $overrides);
    }

    public function test_guests_and_non_admins_cannot_reach_admin_booking_routes(): void
    {
        $booking = Booking::factory()->create();
        $user = User::factory()->create(['is_admin' => false]);

        $this->get('/admin/bookings')->assertRedirect('/login');
        $this->post("/admin/bookings/{$booking->id}/confirm")->assertRedirect('/login');

        $this->actingAs($user)->get('/admin/bookings')->assertRedirect('/');
        $this->actingAs($user)->post("/admin/bookings/{$booking->id}/confirm")->assertRedirect('/');
        $this->actingAs($user)->put("/admin/bookings/{$booking->id}", ['status' => 'cancelled'])->assertRedirect('/');
        $this->actingAs($user)->get('/admin/court-settings')->assertRedirect('/');
        $this->actingAs($user)->get('/admin/spa/bookings')->assertRedirect('/');

        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_admin_booking_pages_render_existing_components(): void
    {
        $booking = Booking::factory()->create();

        $this->actingAs($this->admin)->get('/admin/bookings')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Bookings/Index')->has('bookings.data', 1));
        $this->actingAs($this->admin)->get('/admin/bookings/create')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Bookings/Create'));
        $this->actingAs($this->admin)->get("/admin/bookings/{$booking->id}")->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Bookings/Show')
                ->where('booking.id', $booking->id)
                ->where('allowedTransitions', ['confirmed', 'cancelled']));
        $this->actingAs($this->admin)->get('/admin/bookings/calendar')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Bookings/Calendar'));
        $this->actingAs($this->admin)->get('/admin/room-availability')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/RoomInventory/Index'));

        // resource routes without a controller method are gone
        $this->actingAs($this->admin)->get("/admin/bookings/{$booking->id}/edit")->assertNotFound();
    }

    public function test_admin_date_filters_include_the_boundary_days(): void
    {
        $room = $this->room();
        Booking::factory()->for($room)->stay($this->date(3), $this->date(5))->create();

        $this->actingAs($this->admin)->get("/admin/bookings?date_from={$this->date(3)}&date_to={$this->date(5)}")
            ->assertInertia(fn (Assert $page) => $page->has('bookings.data', 1));
    }

    public function test_admin_creates_a_booking_with_server_calculated_price(): void
    {
        $room = $this->room(['price_per_night' => 100, 'discounted_price' => 70]);

        $this->actingAs($this->admin)->post('/admin/bookings', $this->createPayload($room, ['rooms_count' => 2, 'adults' => 2]))
            ->assertRedirect()->assertSessionHasNoErrors();

        $booking = Booking::sole();
        $this->assertEquals(70 * 2 * 2, (float) $booking->total_price);
        $this->assertSame('Petrov', $booking->last_name);
        Mail::assertNothingQueued(); // pending: no confirmation yet
    }

    public function test_admin_can_override_the_price(): void
    {
        $room = $this->room();

        $this->actingAs($this->admin)->post('/admin/bookings', $this->createPayload($room, ['total_price' => 150]))
            ->assertSessionHasNoErrors();

        $this->assertEquals(150, (float) Booking::sole()->total_price);
    }

    public function test_creating_a_confirmed_booking_sends_the_confirmation_once(): void
    {
        $room = $this->room();

        $this->actingAs($this->admin)->post('/admin/bookings', $this->createPayload($room, ['status' => 'confirmed']))
            ->assertSessionHasNoErrors();

        $booking = Booking::sole();
        $this->assertSame('confirmed', $booking->status);
        $this->assertNotNull($booking->confirmed_at);
        Mail::assertQueued(BookingConfirmed::class, 1);
        Mail::assertQueued(BookingConfirmed::class, fn ($mail) => $mail->hasTo('petar@example.com'));
    }

    public function test_admin_create_validation(): void
    {
        $room = $this->room(['max_guests' => 2], quantity: 1);
        Booking::factory()->for($room)->stay($this->date(3), $this->date(5))->confirmed()->create();
        $free = $this->room(['max_guests' => 2], quantity: 3);

        $cases = [
            'no availability' => [$room, [], 'rooms_count'],
            'missing last name' => [$free, ['last_name' => ''], 'last_name'],
            'too many guests' => [$free, ['adults' => 2, 'children' => 1], 'adults'],
            'more rooms than adults' => [$free, ['rooms_count' => 2, 'adults' => 1], 'adults'],
            'invalid status' => [$free, ['status' => 'checked_in'], 'status'],
            'invalid payment status' => [$free, ['payment_status' => 'whatever'], 'payment_status'],
            'checkout before checkin' => [$free, ['check_out' => $this->date(2)], 'check_out'],
            'past checkin' => [$free, ['check_in' => $this->date(-2)], 'check_in'],
        ];

        foreach ($cases as $label => [$targetRoom, $overrides, $field]) {
            $response = $this->actingAs($this->admin)->post('/admin/bookings', $this->createPayload($targetRoom, $overrides));

            try {
                $response->assertSessionHasErrors($field);
            } catch (AssertionFailedError $e) {
                $this->fail("Case [{$label}]: ".$e->getMessage());
            }
        }

        $this->assertSame(1, Booking::count());
    }

    public function test_confirm_then_check_in_then_check_out(): void
    {
        $booking = Booking::factory()->for($this->room())->create();

        $this->actingAs($this->admin)->post("/admin/bookings/{$booking->id}/confirm")->assertSessionHas('success');
        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->confirmed_at);
        Mail::assertQueued(BookingConfirmed::class, 1);

        $this->actingAs($this->admin)->post("/admin/bookings/{$booking->id}/check-in")->assertSessionHas('success');
        $this->assertSame('checked_in', $booking->fresh()->status);

        $this->actingAs($this->admin)->post("/admin/bookings/{$booking->id}/check-out")->assertSessionHas('success');
        $this->assertSame('checked_out', $booking->fresh()->status);

        Mail::assertQueued(BookingConfirmed::class, 1);
        Mail::assertNotQueued(BookingCancelled::class);
    }

    public function test_invalid_transitions_are_rejected_with_a_flash_error(): void
    {
        $room = $this->room();
        $pending = Booking::factory()->for($room)->create();
        $checkedOut = Booking::factory()->for($room)->status('checked_out')->create();
        $confirmed = Booking::factory()->for($room)->confirmed()->create();

        // no check-in before confirmation
        $this->actingAs($this->admin)->post("/admin/bookings/{$pending->id}/check-in")
            ->assertSessionHas('error')->assertSessionHasErrors('status');
        // no check-out before check-in
        $this->actingAs($this->admin)->post("/admin/bookings/{$confirmed->id}/check-out")->assertSessionHas('error');
        // a finished stay cannot be cancelled or confirmed
        $this->actingAs($this->admin)->post("/admin/bookings/{$checkedOut->id}/cancel")->assertSessionHas('error');
        $this->actingAs($this->admin)->post("/admin/bookings/{$checkedOut->id}/confirm")->assertSessionHas('error');
        // confirming twice does not send a second email
        $this->actingAs($this->admin)->post("/admin/bookings/{$confirmed->id}/confirm")->assertSessionHas('error');

        $this->assertSame('pending', $pending->fresh()->status);
        $this->assertSame('confirmed', $confirmed->fresh()->status);
        $this->assertSame('checked_out', $checkedOut->fresh()->status);
        Mail::assertNothingQueued();
    }

    public function test_cancel_sends_one_email_and_cannot_be_repeated(): void
    {
        $booking = Booking::factory()->for($this->room())->confirmed()->create();

        $this->actingAs($this->admin)->post("/admin/bookings/{$booking->id}/cancel", ['cancellation_reason' => 'Overbooked'])
            ->assertSessionHas('success');
        $this->actingAs($this->admin)->post("/admin/bookings/{$booking->id}/cancel")
            ->assertSessionHas('error');

        $booking->refresh();
        $this->assertSame('cancelled', $booking->status);
        $this->assertNotNull($booking->cancelled_at);
        $this->assertSame('Overbooked', $booking->cancellation_reason);
        Mail::assertQueued(BookingCancelled::class, 1);
    }

    public function test_a_cancelled_booking_is_confirmed_only_if_rooms_are_still_free(): void
    {
        $room = $this->room(quantity: 1);
        $cancelled = Booking::factory()->for($room)->stay($this->date(3), $this->date(5))->cancelled()->create();
        $other = Booking::factory()->for($room)->stay($this->date(4), $this->date(6))->confirmed()->create();

        $this->actingAs($this->admin)->post("/admin/bookings/{$cancelled->id}/confirm")
            ->assertSessionHas('error');
        $this->assertSame('cancelled', $cancelled->fresh()->status);

        $other->update(['status' => 'cancelled']);

        $this->actingAs($this->admin)->post("/admin/bookings/{$cancelled->id}/confirm")
            ->assertSessionHas('success');
        $cancelled->refresh();
        $this->assertSame('confirmed', $cancelled->status);
        $this->assertNull($cancelled->cancelled_at);
        Mail::assertQueued(BookingConfirmed::class, 1);
    }

    public function test_update_rejects_unknown_status_and_routes_status_changes_through_transitions(): void
    {
        $booking = Booking::factory()->for($this->room())->create();

        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", ['status' => 'banana'])
            ->assertSessionHasErrors('status');
        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", ['status' => 'checked_out'])
            ->assertSessionHasErrors('status');
        $this->assertSame('pending', $booking->fresh()->status);

        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", ['status' => 'confirmed'])
            ->assertSessionHasNoErrors();
        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->confirmed_at);
        Mail::assertQueued(BookingConfirmed::class, 1);

        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", ['status' => 'cancelled'])
            ->assertSessionHasNoErrors();
        $this->assertNotNull($booking->fresh()->cancelled_at);
        Mail::assertQueued(BookingCancelled::class, 1);
    }

    public function test_update_rechecks_availability_and_recalculates_the_price(): void
    {
        $room = $this->room(['price_per_night' => 100], quantity: 1);
        $booking = Booking::factory()->for($room)->stay($this->date(3), $this->date(5))->create(['total_price' => 200]);
        Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->confirmed()->create();

        // Extending into a night that is taken is rejected
        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", [
            'check_in' => $this->date(3), 'check_out' => $this->date(6), 'total_price' => 200,
        ])->assertSessionHasErrors('rooms_count');
        $this->assertSame($this->date(5), $booking->fresh()->check_out->toDateString());

        // Moving the dates (the booking does not block itself) recalculates the total
        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", [
            'check_in' => $this->date(1), 'check_out' => $this->date(4), 'total_price' => 200,
        ])->assertSessionHasNoErrors();
        $booking->refresh();
        $this->assertSame($this->date(1), $booking->check_in->toDateString());
        $this->assertEquals(300, (float) $booking->total_price);

        // An explicitly different price is kept
        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", [
            'check_in' => $this->date(1), 'check_out' => $this->date(3), 'total_price' => 123,
        ])->assertSessionHasNoErrors();
        $this->assertEquals(123, (float) $booking->fresh()->total_price);
    }

    public function test_update_validates_dates_and_room_count(): void
    {
        $room = $this->room(quantity: 2);
        $booking = Booking::factory()->for($room)->stay($this->date(3), $this->date(5))->create();

        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", ['check_in' => $this->date(5), 'check_out' => $this->date(5)])
            ->assertSessionHasErrors('check_out');
        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", ['check_out' => $this->date(2)])
            ->assertSessionHasErrors('check_out');
        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", ['rooms_count' => 3, 'adults' => 3])
            ->assertSessionHasErrors('rooms_count');

        $this->actingAs($this->admin)->put("/admin/bookings/{$booking->id}", ['rooms_count' => 2, 'adults' => 2])
            ->assertSessionHasNoErrors();
        $this->assertSame(2, $booking->fresh()->rooms_count);
    }

    public function test_reactivating_through_update_rechecks_availability(): void
    {
        $room = $this->room(quantity: 1);
        $cancelled = Booking::factory()->for($room)->stay($this->date(3), $this->date(5))->cancelled()->create();
        Booking::factory()->for($room)->stay($this->date(3), $this->date(5))->create();

        $this->actingAs($this->admin)->put("/admin/bookings/{$cancelled->id}", ['status' => 'pending'])
            ->assertSessionHasErrors('rooms_count');
        $this->assertSame('cancelled', $cancelled->fresh()->status);
    }
}
