<?php

namespace Tests\Feature\Reservations;

use App\Mail\BookingAdminNotification;
use App\Mail\BookingRequestReceived;
use App\Models\Booking;
use App\Models\EmailTemplate;
use App\Models\Setting;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\AssertionFailedError;

class PublicRoomBookingTest extends ReservationTestCase
{
    public function test_a_guest_can_request_a_booking_and_the_price_is_computed_server_side(): void
    {
        $room = $this->room(['price_per_night' => 100, 'discounted_price' => 80]);

        $this->post('/bookings', $this->bookingPayload($room, [
            'rooms_count' => 2,
            'adults' => 3,
            'children' => 1,
            'check_in' => $this->date(5),
            'check_out' => $this->date(8),
            'total_price' => 1, // ignored
        ]))->assertRedirect()->assertSessionHasNoErrors()->assertSessionHas('success');

        $booking = Booking::sole();
        $this->assertSame(Booking::STATUS_PENDING, $booking->status);
        $this->assertSame(2, $booking->rooms_count);
        $this->assertEquals(80 * 3 * 2, (float) $booking->total_price); // discounted x nights x rooms
        $this->assertSame('en', $booking->locale);
        $this->assertStringStartsWith('RES-', $booking->booking_reference);
    }

    public function test_booking_requests_are_refused_while_online_booking_is_off(): void
    {
        config(['booking.online' => false]);
        $room = $this->room();

        $this->post('/bookings', $this->bookingPayload($room))->assertNotFound();

        $this->assertSame(0, Booking::count());
        Mail::assertNothingQueued();
    }

    public function test_regular_price_is_used_without_a_discount(): void
    {
        $room = $this->room(['price_per_night' => 130]);

        $this->post('/bookings', $this->bookingPayload($room))->assertSessionHasNoErrors();

        $this->assertEquals(260, (float) Booking::sole()->total_price);
    }

    public function test_guest_and_admin_emails_are_queued_exactly_once_to_the_right_recipients(): void
    {
        EmailTemplate::factory()->recipients(['owner@hotel.test', 'desk@hotel.test'])->create(['key' => 'booking_admin_notification']);
        $room = $this->room();

        $this->post('/bookings', $this->bookingPayload($room))->assertSessionHasNoErrors();

        Mail::assertQueued(BookingRequestReceived::class, 1);
        Mail::assertQueued(BookingRequestReceived::class, fn ($mail) => $mail->hasTo('ana@example.com') && count($mail->to) === 1);
        Mail::assertQueued(BookingAdminNotification::class, 2);
        foreach (['owner@hotel.test', 'desk@hotel.test'] as $admin) {
            Mail::assertQueued(BookingAdminNotification::class, fn ($mail) => $mail->hasTo($admin) && count($mail->to) === 1);
        }
    }

    public function test_admin_notification_falls_back_to_admin_setting_then_hotel_email(): void
    {
        $room = $this->room();
        Setting::factory()->keyValue('email', 'info@hotel.test')->create();

        $this->post('/bookings', $this->bookingPayload($room))->assertSessionHasNoErrors();
        Mail::assertQueued(BookingAdminNotification::class, fn ($mail) => $mail->hasTo('info@hotel.test'));

        Setting::factory()->keyValue('admin_notification_emails', 'boss@hotel.test; ops@hotel.test')->create();
        $this->post('/bookings', $this->bookingPayload($room, ['email' => 'second@example.com']))->assertSessionHasNoErrors();
        Mail::assertQueued(BookingAdminNotification::class, fn ($mail) => $mail->hasTo('boss@hotel.test'));
        Mail::assertQueued(BookingAdminNotification::class, fn ($mail) => $mail->hasTo('ops@hotel.test'));
    }

    public function test_rejects_when_not_enough_rooms_are_free(): void
    {
        $room = $this->room(quantity: 2);
        Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->confirmed()->create();

        $this->post('/bookings', $this->bookingPayload($room, ['rooms_count' => 2, 'adults' => 2]))
            ->assertSessionHasErrors(['check_in' => 'Only 1 room(s) of this type are available for the selected dates.']);

        $this->assertSame(1, Booking::count());
        Mail::assertNothingQueued();
    }

    public function test_a_cancelled_booking_frees_the_room_and_back_to_back_is_allowed(): void
    {
        $room = $this->room(quantity: 1);
        Booking::factory()->for($room)->stay($this->date(5), $this->date(7))->cancelled()->create();
        Booking::factory()->for($room)->stay($this->date(3), $this->date(5))->confirmed()->create();

        $this->post('/bookings', $this->bookingPayload($room))->assertSessionHasNoErrors();

        $this->assertSame(3, Booking::count());
    }

    public function test_the_availability_recheck_inside_the_locked_transaction_rejects_a_concurrent_booking(): void
    {
        $room = $this->room(quantity: 1);
        $baseLevel = DB::transactionLevel();
        $injected = false;
        $availabilityCheckLevels = [];

        // Simulate a concurrent request that books the last room after this request was validated
        // but before it reaches its transaction; record where the availability query runs.
        DB::connection()->beforeExecuting(function (string $sql) use (&$injected, &$availabilityCheckLevels, $room, $baseLevel) {
            if (str_contains($sql, 'from "bookings"') && str_contains($sql, '"status" not in')) {
                $availabilityCheckLevels[] = DB::transactionLevel();
            }

            if (! $injected && str_contains($sql, 'from "rooms"') && DB::transactionLevel() === $baseLevel) {
                $injected = true;
                DB::table('bookings')->insert([
                    'booking_reference' => 'RES-CONCURRENT',
                    'room_id' => $room->id,
                    'rooms_count' => 1,
                    'name' => 'Other',
                    'email' => 'other@example.com',
                    'check_in' => $this->date(5).' 00:00:00',
                    'check_out' => $this->date(7).' 00:00:00',
                    'adults' => 1,
                    'children' => 0,
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $this->post('/bookings', $this->bookingPayload($room))
            ->assertSessionHasErrors(['check_in' => 'This room type is no longer available for the selected dates.']);

        $this->assertTrue($injected);
        $this->assertNotEmpty($availabilityCheckLevels);
        foreach ($availabilityCheckLevels as $level) {
            $this->assertGreaterThan($baseLevel, $level, 'The availability check must run inside the booking transaction.');
        }
        $this->assertSame(['RES-CONCURRENT'], Booking::pluck('booking_reference')->all());
        Mail::assertNothingQueued();
    }

    public function test_validation_rejections(): void
    {
        $room = $this->room(['max_guests' => 2], quantity: 5);
        $inactive = $this->room(['is_active' => false]);

        $cases = [
            'past check-in' => [['check_in' => $this->date(-1), 'check_out' => $this->date(1)], 'check_in'],
            'check-out before check-in' => [['check_in' => $this->date(5), 'check_out' => $this->date(4)], 'check_out'],
            'same-day check-out' => [['check_in' => $this->date(5), 'check_out' => $this->date(5)], 'check_out'],
            'stay over 60 nights' => [['check_in' => $this->date(5), 'check_out' => $this->date(66)], 'check_out'],
            'malformed date' => [['check_in' => 'tomorrow-ish'], 'check_in'],
            'more rooms than adults' => [['rooms_count' => 3, 'adults' => 2], 'adults'],
            'too many guests' => [['rooms_count' => 1, 'adults' => 2, 'children' => 1], 'adults'],
            'missing last name' => [['last_name' => ''], 'last_name'],
            'inactive room' => [['room_id' => $inactive->id], 'room_id'],
            'rooms_count above capacity' => [['rooms_count' => 6, 'adults' => 6], 'check_in'],
            'zero rooms' => [['rooms_count' => 0], 'rooms_count'],
        ];

        $this->withoutMiddleware(ThrottleRequests::class);

        foreach ($cases as $label => [$overrides, $field]) {
            $response = $this->post('/bookings', $this->bookingPayload($room, $overrides));

            try {
                $response->assertSessionHasErrors($field);
            } catch (AssertionFailedError $e) {
                $this->fail("Case [{$label}]: ".$e->getMessage());
            }

            $this->assertSame(0, Booking::count(), "Booking was created for case: {$label}");
        }

        Mail::assertNothingQueued();
    }

    public function test_sixty_nights_is_the_longest_stay_accepted(): void
    {
        $room = $this->room();

        $this->post('/bookings', $this->bookingPayload($room, ['check_in' => $this->date(5), 'check_out' => $this->date(65)]))
            ->assertSessionHasNoErrors();
    }

    public function test_honeypot_submissions_are_rejected(): void
    {
        $room = $this->room();

        $this->post('/bookings', $this->bookingPayload($room, ['website' => 'http://spam.example']))
            ->assertSessionHasErrors('website');

        $this->assertSame(0, Booking::count());
        Mail::assertNothingQueued();
    }

    public function test_booking_submissions_are_throttled(): void
    {
        $room = $this->room(quantity: 50);

        for ($i = 0; $i < 10; $i++) {
            $this->post('/bookings', $this->bookingPayload($room, ['email' => "guest{$i}@example.com"]))->assertRedirect();
        }

        $this->post('/bookings', $this->bookingPayload($room))->assertStatus(429);
        $this->assertSame(10, Booking::count());
    }
}
