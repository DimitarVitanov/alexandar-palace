<?php

namespace Tests\Feature\Admin;

use App\Mail\SpaBookingConfirmed;
use App\Mail\SpaBookingReceived;
use App\Models\SpaBlockedDate;
use App\Models\SpaBooking;
use App\Models\SpaService;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\AssertionFailedError;
use Tests\Feature\Reservations\ReservationTestCase;

class SpaBookingAdminTest extends ReservationTestCase
{
    protected User $admin;

    protected SpaService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->admin();
        $this->service = SpaService::factory()->open('09:00', '18:00', 1)->create([
            'name' => ['en' => 'Hot Stone Massage', 'mk' => 'Масажа'],
            'price' => 60,
            'discounted_price' => 45,
            'duration_minutes' => 90,
            'max_guests' => 2,
        ]);
    }

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'spa_service_id' => $this->service->id,
            'name' => 'Maja',
            'email' => 'maja@example.com',
            'phone' => '070',
            'booking_date' => $this->date(2),
            'start_time' => '10:00',
            'guests' => 2,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'total_price' => 1, // ignored
            'end_time' => '23:00', // ignored
        ], $overrides);
    }

    public function test_spa_admin_pages_render(): void
    {
        $booking = SpaBooking::factory()->create(['spa_service_id' => $this->service->id]);

        $this->actingAs($this->admin)->get('/admin/spa/bookings')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Spa/Bookings/Index')->has('bookings.data', 1));
        $this->actingAs($this->admin)->get('/admin/spa/bookings/create')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Spa/Bookings/Create')
                ->where('services.0.name', 'Hot Stone Massage')
                ->where('services.0.effective_price', 45));
        $this->actingAs($this->admin)->get("/admin/spa/bookings/{$booking->id}")->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Spa/Bookings/Show')
                ->where('booking.id', $booking->id)
                ->where('allowedTransitions', ['confirmed', 'cancelled']));
        $this->actingAs($this->admin)->get('/admin/spa/bookings/calendar?month='.now()->format('Y-m'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Spa/Bookings/Calendar')
                ->has('bookings', 1)
                ->where('bookings.0.service', 'Hot Stone Massage'));

        $this->actingAs($this->admin)->get("/admin/spa/bookings/{$booking->id}/edit")->assertNotFound();
    }

    public function test_store_computes_end_time_and_price_from_the_service(): void
    {
        $this->actingAs($this->admin)->post('/admin/spa/bookings', $this->payload())
            ->assertRedirect()->assertSessionHasNoErrors();

        $booking = SpaBooking::sole();
        $this->assertEquals(90, (float) $booking->total_price); // 45 (discounted) x 2 guests
        $this->assertSame('11:30', substr($booking->end_time, 0, 5));
        $this->assertSame('pending', $booking->status);
        Mail::assertQueued(SpaBookingReceived::class, fn ($mail) => $mail->hasTo('maja@example.com'));
        Mail::assertNotQueued(SpaBookingConfirmed::class);
    }

    public function test_store_as_confirmed_sends_the_confirmation(): void
    {
        $this->actingAs($this->admin)->post('/admin/spa/bookings', $this->payload(['status' => 'confirmed']))
            ->assertSessionHasNoErrors();

        $this->assertNotNull(SpaBooking::sole()->confirmed_at);
        Mail::assertQueued(SpaBookingConfirmed::class, 1);
        Mail::assertNotQueued(SpaBookingReceived::class);
    }

    public function test_store_checks_service_availability(): void
    {
        SpaBooking::factory()->create(['spa_service_id' => $this->service->id, 'booking_date' => $this->date(2), 'start_time' => '10:00', 'end_time' => '11:30']);
        SpaBlockedDate::create(['spa_service_id' => null, 'blocked_date' => $this->date(5), 'reason' => 'Closed']);

        $cases = [
            'overlapping booking' => [['start_time' => '11:00'], 'start_time'],
            'outside opening hours' => [['start_time' => '17:00'], 'start_time'], // ends 18:30
            'before opening' => [['start_time' => '08:00'], 'start_time'],
            'blocked date' => [['booking_date' => $this->date(5)], 'start_time'],
            'past time today' => [['booking_date' => now()->toDateString(), 'start_time' => '09:00'], 'start_time'],
            'too many guests' => [['guests' => 3], 'guests'],
            'invalid status' => [['status' => 'completed'], 'status'],
            'inactive service' => [['spa_service_id' => SpaService::factory()->create(['is_active' => false])->id], 'spa_service_id'],
        ];

        foreach ($cases as $label => [$overrides, $field]) {
            $response = $this->actingAs($this->admin)->post('/admin/spa/bookings', $this->payload($overrides));

            try {
                $response->assertSessionHasErrors($field);
            } catch (AssertionFailedError $e) {
                $this->fail("Case [{$label}]: ".$e->getMessage());
            }
        }

        // back-to-back is fine
        $this->actingAs($this->admin)->post('/admin/spa/bookings', $this->payload(['start_time' => '11:30']))
            ->assertSessionHasNoErrors();
        $this->assertSame(2, SpaBooking::count());
    }

    public function test_concurrent_capacity_allows_parallel_bookings(): void
    {
        $service = SpaService::factory()->open('09:00', '18:00', 2)->create(['duration_minutes' => 60, 'max_guests' => 1, 'price' => 30]);

        foreach (['a', 'b'] as $guest) {
            $this->actingAs($this->admin)->post('/admin/spa/bookings', $this->payload([
                'spa_service_id' => $service->id, 'guests' => 1, 'email' => "{$guest}@example.com",
            ]))->assertSessionHasNoErrors();
        }

        $this->actingAs($this->admin)->post('/admin/spa/bookings', $this->payload([
            'spa_service_id' => $service->id, 'guests' => 1, 'start_time' => '10:30',
        ]))->assertSessionHasErrors('start_time');
    }

    public function test_confirm_cancel_and_invalid_transitions(): void
    {
        $booking = SpaBooking::factory()->create(['spa_service_id' => $this->service->id]);

        $this->actingAs($this->admin)->post("/admin/spa/bookings/{$booking->id}/confirm")->assertSessionHas('success');
        $this->assertSame('confirmed', $booking->fresh()->status);
        Mail::assertQueued(SpaBookingConfirmed::class, 1);

        $this->actingAs($this->admin)->post("/admin/spa/bookings/{$booking->id}/confirm")->assertSessionHas('error');
        Mail::assertQueued(SpaBookingConfirmed::class, 1);

        $this->actingAs($this->admin)->put("/admin/spa/bookings/{$booking->id}", ['status' => 'completed'])->assertSessionHasNoErrors();
        $this->assertSame('completed', $booking->fresh()->status);

        $this->actingAs($this->admin)->post("/admin/spa/bookings/{$booking->id}/cancel")->assertSessionHas('error');
        $this->actingAs($this->admin)->put("/admin/spa/bookings/{$booking->id}", ['status' => 'whatever'])->assertSessionHasErrors('status');
        $this->assertSame('completed', $booking->fresh()->status);
    }

    public function test_cancelling_frees_the_slot_and_reactivation_rechecks_it(): void
    {
        $booking = SpaBooking::factory()->create(['spa_service_id' => $this->service->id, 'booking_date' => $this->date(2), 'start_time' => '10:00', 'end_time' => '11:30']);

        $this->actingAs($this->admin)->post("/admin/spa/bookings/{$booking->id}/cancel", ['cancellation_reason' => 'Sick'])->assertSessionHas('success');
        $this->assertSame('Sick', $booking->fresh()->cancellation_reason);

        $this->actingAs($this->admin)->post('/admin/spa/bookings', $this->payload())->assertSessionHasNoErrors();

        $this->actingAs($this->admin)->post("/admin/spa/bookings/{$booking->id}/confirm")->assertSessionHas('error');
        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    public function test_update_recalculates_price_and_rechecks_availability(): void
    {
        $booking = SpaBooking::factory()->create(['spa_service_id' => $this->service->id, 'booking_date' => $this->date(2), 'start_time' => '10:00', 'end_time' => '11:30', 'guests' => 1, 'total_price' => 45]);
        SpaBooking::factory()->create(['spa_service_id' => $this->service->id, 'booking_date' => $this->date(2), 'start_time' => '14:00', 'end_time' => '15:30']);

        $this->actingAs($this->admin)->put("/admin/spa/bookings/{$booking->id}", ['start_time' => '13:30'])
            ->assertSessionHasErrors('start_time');

        $this->actingAs($this->admin)->put("/admin/spa/bookings/{$booking->id}", ['start_time' => '12:00', 'guests' => 2])
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('13:30', substr($booking->end_time, 0, 5));
        $this->assertEquals(90, (float) $booking->total_price);
    }

    public function test_spa_service_availability_ignores_cancelled_and_handles_time_formats(): void
    {
        SpaBooking::factory()->status('cancelled')->create(['spa_service_id' => $this->service->id, 'booking_date' => $this->date(2), 'start_time' => '10:00:00', 'end_time' => '11:30:00']);

        $this->assertTrue($this->service->isAvailable($this->date(2), '10:00', '11:30'));
        $this->assertFalse($this->service->isAvailable($this->date(2), '17:00', '18:30'));
    }

    public function test_spa_emails_show_the_service_name(): void
    {
        $booking = SpaBooking::factory()->create(['spa_service_id' => $this->service->id]);

        $this->assertStringContainsString('Hot Stone Massage', (new SpaBookingConfirmed($booking))->render());
        $this->assertStringContainsString('Hot Stone Massage', (new SpaBookingReceived($booking))->render());
    }
}
