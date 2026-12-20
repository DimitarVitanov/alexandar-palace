<?php

namespace Tests\Feature\Reservations;

use App\Mail\TennisBookingConfirmation;
use App\Mail\TennisBookingReceived;
use App\Models\CourtSetting;
use App\Models\Setting;
use App\Models\TennisCourtBooking;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\AssertionFailedError;

class TennisBookingTest extends ReservationTestCase
{
    protected function payload(CourtSetting $court, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Marko',
            'email' => 'marko@example.com',
            'phone' => '+389 70 555 666',
            'booking_date' => $this->date(2),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'court_type' => $court->court_type,
            'court_number' => $court->court_number,
            'price_option' => $court->price_options[0]['key'],
            'players' => 2,
            'message' => null,
        ], $overrides);
    }

    protected function slots(CourtSetting $court, string $date, ?string $option = null)
    {
        return $this->getJson('/activities/available-slots?'.http_build_query(array_filter([
            'court_type' => $court->court_type,
            'court_number' => $court->court_number,
            'date' => $date,
            'price_option' => $option,
        ])));
    }

    public function test_a_booking_is_created_with_the_banded_price(): void
    {
        $court = CourtSetting::factory()->create();

        // 14:00-15:00 at 400 + 15:00-16:00 at 500
        $this->post('/activities/book', $this->payload($court, ['start_time' => '14:00', 'end_time' => '16:00']))
            ->assertRedirect()->assertSessionHasNoErrors();

        $booking = TennisCourtBooking::sole();
        $this->assertEquals(900, (float) $booking->total_price);
        $this->assertSame('pending', $booking->status);
        $this->assertSame('standard', $booking->price_option);
        $this->assertSame(1, $booking->units);
    }

    public function test_admin_and_guest_mails_are_queued_once_per_recipient(): void
    {
        $court = CourtSetting::factory()->create();
        Setting::factory()->keyValue('tennis_booking_emails', 'courts@hotel.test, manager@hotel.test')->create();

        $this->post('/activities/book', $this->payload($court))->assertSessionHasNoErrors();

        Mail::assertQueued(TennisBookingReceived::class, 2);
        Mail::assertQueued(TennisBookingReceived::class, fn ($mail) => $mail->hasTo('courts@hotel.test') && count($mail->to) === 1);
        Mail::assertQueued(TennisBookingReceived::class, fn ($mail) => $mail->hasTo('manager@hotel.test') && count($mail->to) === 1);
        Mail::assertQueued(TennisBookingConfirmation::class, 1);
        Mail::assertQueued(TennisBookingConfirmation::class, fn ($mail) => $mail->hasTo('marko@example.com'));
    }

    public function test_admin_mail_falls_back_to_admin_settings_not_a_personal_address(): void
    {
        $court = CourtSetting::factory()->create();
        Setting::factory()->keyValue('admin_notification_emails', ['reception@hotel.test'])->create();

        $this->post('/activities/book', $this->payload($court))->assertSessionHasNoErrors();

        Mail::assertQueued(TennisBookingReceived::class, 1);
        Mail::assertQueued(TennisBookingReceived::class, fn ($mail) => $mail->hasTo('reception@hotel.test'));
        Mail::assertNotQueued(TennisBookingReceived::class, fn ($mail) => $mail->hasTo('vitanov1@yahoo.com'));
    }

    public function test_slots_exclude_booked_blocked_and_past_times(): void
    {
        $court = CourtSetting::factory()->create(['blocked_dates' => [$this->date(4)]]);
        TennisCourtBooking::factory()->forCourt($court)->create(['booking_date' => $this->date(2), 'start_time' => '10:00', 'end_time' => '12:00']);
        TennisCourtBooking::factory()->forCourt($court)->status('cancelled')->create(['booking_date' => $this->date(2), 'start_time' => '14:00', 'end_time' => '15:00']);

        $slots = $this->slots($court, $this->date(2))->assertOk()->json('slots');
        $this->assertNotContains('10:00', $slots);
        $this->assertNotContains('11:00', $slots);
        $this->assertContains('12:00', $slots);
        $this->assertContains('14:00', $slots); // cancelled booking frees the slot

        $this->assertSame([], $this->slots($court, $this->date(4))->json('slots'));  // blocked date
        $this->assertSame([], $this->slots($court, $this->date(-1))->json('slots')); // past date

        // Today at 12:00: earlier slots are gone
        $today = $this->slots($court, now()->toDateString())->json('slots');
        $this->assertSame('12:00', $today[0]);
        $this->assertNotContains('11:00', $today);
    }

    public function test_slots_endpoint_validates_its_input(): void
    {
        $court = CourtSetting::factory()->create();

        $this->slots($court, 'not-a-date')->assertStatus(422);

        $inactive = CourtSetting::factory()->inactive()->create();
        $this->assertSame([], $this->slots($inactive, $this->date(2))->json('slots'));
    }

    public function test_a_taken_slot_cannot_be_booked_twice(): void
    {
        $court = CourtSetting::factory()->create();
        TennisCourtBooking::factory()->forCourt($court)->status('confirmed')->create(['booking_date' => $this->date(2), 'start_time' => '10:00', 'end_time' => '11:00']);

        $this->post('/activities/book', $this->payload($court, ['start_time' => '09:00', 'end_time' => '11:00']))
            ->assertSessionHasErrors('start_time');

        // back-to-back is fine
        $this->post('/activities/book', $this->payload($court, ['start_time' => '11:00', 'end_time' => '12:00']))
            ->assertSessionHasNoErrors();

        $this->assertSame(2, TennisCourtBooking::count());
    }

    public function test_capacity_is_shared_between_units_on_a_two_hoop_court(): void
    {
        $court = CourtSetting::factory()->basketball()->create();

        $this->post('/activities/book', $this->payload($court, ['price_option' => 'hoop', 'email' => 'a@example.com']))->assertSessionHasNoErrors();
        $this->assertNotContains('10:00', $this->slots($court, $this->date(2), 'full')->json('slots'));
        $this->assertContains('10:00', $this->slots($court, $this->date(2), 'hoop')->json('slots'));

        // full court needs both hoops
        $this->post('/activities/book', $this->payload($court, ['price_option' => 'full', 'email' => 'b@example.com']))->assertSessionHasErrors('start_time');

        $this->post('/activities/book', $this->payload($court, ['price_option' => 'hoop', 'email' => 'c@example.com']))->assertSessionHasNoErrors();
        $this->post('/activities/book', $this->payload($court, ['price_option' => 'hoop', 'email' => 'd@example.com']))->assertSessionHasErrors('start_time');

        $this->assertSame(2, TennisCourtBooking::count());
        $this->assertEquals(650, (float) TennisCourtBooking::first()->total_price);
    }

    public function test_rejections(): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $court = CourtSetting::factory()->create(['blocked_dates' => [$this->date(4)], 'max_players' => 4]);
        $inactive = CourtSetting::factory()->inactive()->create();

        $cases = [
            'blocked date' => [['booking_date' => $this->date(4)], 'start_time'],
            'slot already started today' => [['booking_date' => now()->toDateString(), 'start_time' => '10:00', 'end_time' => '11:00'], 'start_time'],
            'past date' => [['booking_date' => $this->date(-1)], 'booking_date'],
            'too many players' => [['players' => 5], 'players'],
            'slot not offered' => [['start_time' => '22:00', 'end_time' => '23:00'], 'start_time'],
            'not on the slot grid' => [['start_time' => '10:30', 'end_time' => '11:30'], 'start_time'],
            'end before start' => [['start_time' => '11:00', 'end_time' => '10:00'], 'end_time'],
            'inactive court' => [['court_type' => $inactive->court_type, 'court_number' => $inactive->court_number], 'court_number'],
            'unknown price option' => [['price_option' => 'vip'], 'court_number'],
            'unknown court type' => [['court_type' => 'golf'], 'court_type'],
        ];

        foreach ($cases as $label => [$overrides, $field]) {
            $response = $this->post('/activities/book', $this->payload($court, $overrides));

            try {
                $response->assertSessionHasErrors($field);
            } catch (AssertionFailedError $e) {
                $this->fail("Case [{$label}]: ".$e->getMessage());
            }
        }

        $this->assertSame(0, TennisCourtBooking::count());
        Mail::assertNothingQueued();
    }

    public function test_a_later_slot_today_is_bookable(): void
    {
        $court = CourtSetting::factory()->create();

        $this->post('/activities/book', $this->payload($court, ['booking_date' => now()->toDateString(), 'start_time' => '13:00', 'end_time' => '14:00']))
            ->assertSessionHasNoErrors();
    }

    public function test_the_slot_recheck_runs_inside_the_court_lock(): void
    {
        $court = CourtSetting::factory()->create();
        $baseLevel = DB::transactionLevel();
        $levels = [];

        DB::connection()->beforeExecuting(function (string $sql) use (&$levels) {
            if (str_contains($sql, 'from "tennis_court_bookings"')) {
                $levels[] = DB::transactionLevel();
            }
        });

        $this->post('/activities/book', $this->payload($court))->assertSessionHasNoErrors();

        $this->assertNotEmpty($levels);
        $this->assertGreaterThan($baseLevel, min($levels));
    }

    public function test_honeypot_and_throttle(): void
    {
        $court = CourtSetting::factory()->create();

        $this->post('/activities/book', $this->payload($court, ['website' => 'x']))->assertSessionHasErrors('website');
        $this->assertSame(0, TennisCourtBooking::count());

        for ($i = 1; $i < 10; $i++) {
            $this->post('/activities/book', $this->payload($court, ['start_time' => sprintf('%02d:00', 8 + $i), 'end_time' => sprintf('%02d:00', 9 + $i)]));
        }

        $this->post('/activities/book', $this->payload($court))->assertStatus(429);
    }
}
