<?php

namespace Tests\Feature\Admin;

use App\Mail\TennisBookingApproved;
use App\Mail\TennisBookingCancelled;
use App\Models\CourtSetting;
use App\Models\Setting;
use App\Models\TennisCourtBooking;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Feature\Reservations\ReservationTestCase;

class TennisBookingAdminTest extends ReservationTestCase
{
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->admin();
    }

    public function test_pages_render_and_bookings_are_marked_read_only_when_opened(): void
    {
        $court = CourtSetting::factory()->create();
        $first = TennisCourtBooking::factory()->forCourt($court)->create();
        $second = TennisCourtBooking::factory()->forCourt($court)->create(['start_time' => '12:00', 'end_time' => '13:00']);

        $this->actingAs($this->admin)->get('/admin/tennis-court-bookings')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/TennisCourtBookings/Index')
                ->where('stats.unread', 2)
                ->has('emailRecipients'));

        // Listing does not mark anything as read
        $this->assertFalse($first->fresh()->is_read);

        $this->actingAs($this->admin)->get("/admin/tennis-court-bookings/{$first->id}")->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/TennisCourtBookings/Show')
                ->where('allowedTransitions', ['confirmed', 'cancelled'])
                ->where('court.id', $court->id));

        $this->assertTrue($first->fresh()->is_read);
        $this->assertFalse($second->fresh()->is_read);

        $this->actingAs($this->admin)->get('/admin/tennis-court-bookings/calendar')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/TennisCourtBookings/Calendar'));
    }

    public function test_date_filter_matches_stored_dates(): void
    {
        $court = CourtSetting::factory()->create();
        TennisCourtBooking::factory()->forCourt($court)->create(['booking_date' => $this->date(3)]);
        TennisCourtBooking::factory()->forCourt($court)->create(['booking_date' => $this->date(4)]);

        $this->actingAs($this->admin)->get('/admin/tennis-court-bookings?date='.$this->date(3))
            ->assertInertia(fn (Assert $page) => $page->has('bookings.data', 1));
    }

    public function test_calendar_lists_every_booking_in_a_slot_with_usage(): void
    {
        $court = CourtSetting::factory()->basketball()->create();
        $hoopA = TennisCourtBooking::factory()->forCourt($court)->create(['booking_date' => $this->date(3), 'start_time' => '10:00', 'end_time' => '11:00', 'price_option' => 'hoop', 'units' => 1]);
        $hoopB = TennisCourtBooking::factory()->forCourt($court)->status('confirmed')->create(['booking_date' => $this->date(3), 'start_time' => '10:00', 'end_time' => '12:00', 'price_option' => 'hoop', 'units' => 1]);
        TennisCourtBooking::factory()->forCourt($court)->status('cancelled')->create(['booking_date' => $this->date(3), 'start_time' => '10:00', 'end_time' => '11:00']);

        $key = "basketball_{$court->court_number}";

        $this->actingAs($this->admin)->get('/admin/tennis-court-bookings/calendar?date='.$this->date(3))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/TennisCourtBookings/Calendar')
                ->where('selectedDate', $this->date(3))
                ->has("schedule.{$key}.slots.10:00.bookings", 2)
                ->where("schedule.{$key}.slots.10:00.used", 2)
                ->where("schedule.{$key}.slots.10:00.capacity", 2)
                ->where("schedule.{$key}.slots.10:00.free", 0)
                ->where("schedule.{$key}.slots.11:00.used", 1)
                ->where("schedule.{$key}.slots.11:00.bookings.0.id", $hoopB->id)
                ->where("schedule.{$key}.slots.12:00.used", 0)
                ->where("schedule.{$key}.bookings_count", 2));

        $this->assertNotNull($hoopA);
    }

    public function test_confirm_and_cancel_email_the_customer_once(): void
    {
        $court = CourtSetting::factory()->create();
        $booking = TennisCourtBooking::factory()->forCourt($court)->create(['locale' => 'mk']);

        $this->actingAs($this->admin)->post("/admin/tennis-court-bookings/{$booking->id}/confirm")->assertSessionHas('success');
        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->confirmed_at);
        Mail::assertQueued(TennisBookingApproved::class, fn ($mail) => $mail->hasTo($booking->email) && $mail->mailLocale === 'mk');

        // second confirm is refused, no second email
        $this->actingAs($this->admin)->post("/admin/tennis-court-bookings/{$booking->id}/confirm")->assertSessionHas('error');
        Mail::assertQueued(TennisBookingApproved::class, 1);

        $this->actingAs($this->admin)->post("/admin/tennis-court-bookings/{$booking->id}/cancel")->assertSessionHas('success');
        $this->actingAs($this->admin)->post("/admin/tennis-court-bookings/{$booking->id}/cancel")->assertSessionHas('error');
        $this->assertSame('cancelled', $booking->fresh()->status);
        Mail::assertQueued(TennisBookingCancelled::class, 1);
        Mail::assertQueued(TennisBookingCancelled::class, fn ($mail) => $mail->hasTo($booking->email));
    }

    public function test_cancellation_email_renders(): void
    {
        $booking = TennisCourtBooking::factory()->create(['locale' => 'mk']);

        $html = (new TennisBookingCancelled($booking, 'mk'))->render();
        $this->assertStringContainsString('Откажано', $html);
        $this->assertStringContainsString('10:00', $html);
    }

    public function test_status_updates_follow_the_transition_rules(): void
    {
        $court = CourtSetting::factory()->create();
        $completed = TennisCourtBooking::factory()->forCourt($court)->status('completed')->create();
        $pending = TennisCourtBooking::factory()->forCourt($court)->create(['start_time' => '15:00', 'end_time' => '16:00']);

        $this->actingAs($this->admin)->put("/admin/tennis-court-bookings/{$completed->id}", ['status' => 'pending'])
            ->assertSessionHasErrors('status');
        $this->actingAs($this->admin)->put("/admin/tennis-court-bookings/{$pending->id}", ['status' => 'completed'])
            ->assertSessionHasErrors('status');
        $this->actingAs($this->admin)->put("/admin/tennis-court-bookings/{$pending->id}", ['status' => 'rejected'])
            ->assertSessionHasErrors('status');

        $this->actingAs($this->admin)->put("/admin/tennis-court-bookings/{$pending->id}", ['status' => 'pending', 'admin_notes' => 'Called back'])
            ->assertSessionHasNoErrors();
        $this->assertSame('Called back', $pending->fresh()->admin_notes);

        $this->actingAs($this->admin)->put("/admin/tennis-court-bookings/{$pending->id}", ['status' => 'cancelled'])
            ->assertSessionHasNoErrors();
        Mail::assertQueued(TennisBookingCancelled::class, 1);
        $this->assertSame('completed', $completed->fresh()->status);
    }

    public function test_reactivating_a_cancelled_booking_requires_a_free_slot(): void
    {
        $court = CourtSetting::factory()->create();
        $cancelled = TennisCourtBooking::factory()->forCourt($court)->status('cancelled')->create();
        $taken = TennisCourtBooking::factory()->forCourt($court)->status('confirmed')->create();

        $this->actingAs($this->admin)->post("/admin/tennis-court-bookings/{$cancelled->id}/confirm")->assertSessionHas('error');
        $this->assertSame('cancelled', $cancelled->fresh()->status);

        $taken->update(['status' => 'cancelled']);

        $this->actingAs($this->admin)->post("/admin/tennis-court-bookings/{$cancelled->id}/confirm")->assertSessionHas('success');
        $this->assertSame('confirmed', $cancelled->fresh()->status);
    }

    public function test_recipients_editor_saves_a_normalised_list(): void
    {
        $this->actingAs($this->admin)->post('/admin/tennis-court-bookings/recipients', ['emails' => 'Courts@Hotel.test; bad, manager@hotel.test'])
            ->assertSessionHasNoErrors();

        $this->assertSame('courts@hotel.test, manager@hotel.test', Setting::where('key', 'tennis_booking_emails')->value('value'));

        $this->actingAs($this->admin)->post('/admin/tennis-court-bookings/recipients', ['emails' => 'nope'])
            ->assertSessionHasErrors('emails');

        $this->actingAs($this->admin)->get('/admin/tennis-court-bookings')
            ->assertInertia(fn (Assert $page) => $page->where('emailRecipients', 'courts@hotel.test, manager@hotel.test'));
    }

    public function test_congress_and_celebration_recipient_screens_have_no_personal_fallback(): void
    {
        Setting::factory()->keyValue('email', 'info@hotel.test')->create();

        $this->actingAs($this->admin)->get('/admin/congress-contacts')
            ->assertInertia(fn (Assert $page) => $page->where('emailRecipients', 'info@hotel.test'));
        $this->actingAs($this->admin)->get('/admin/celebration-contacts')
            ->assertInertia(fn (Assert $page) => $page->where('emailRecipients', 'info@hotel.test'));
    }
}
