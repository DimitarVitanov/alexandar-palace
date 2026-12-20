<?php

namespace Tests\Feature\Reservations;

use App\Mail\BookingAdminNotification;
use App\Mail\BookingConfirmed;
use App\Mail\NewsletterWelcome;
use App\Models\Booking;
use App\Models\EmailTemplate;
use App\Models\Setting;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class NotificationServiceTest extends ReservationTestCase
{
    public function test_recipient_values_are_normalised_from_strings_arrays_and_json(): void
    {
        $this->assertSame(['a@x.test', 'b@x.test'], NotificationService::normaliseEmails(' A@x.test, b@x.test;not-an-email ,a@x.test'));
        $this->assertSame(['a@x.test', 'b@x.test'], NotificationService::normaliseEmails(['a@x.test', 'b@x.test', '']));
        $this->assertSame(['a@x.test'], NotificationService::normaliseEmails('["a@x.test"]'));
        $this->assertSame(['a@x.test', 'b@x.test'], NotificationService::normaliseEmails("a@x.test\nb@x.test"));
        $this->assertSame([], NotificationService::normaliseEmails(null));
    }

    public function test_recipient_fallback_chain(): void
    {
        config(['mail.from.address' => 'from@hotel.test']);
        $this->assertSame(['from@hotel.test'], NotificationService::getRecipients('tennis_booking_emails'));

        Setting::factory()->keyValue('email', 'info@hotel.test')->create();
        $this->assertSame(['info@hotel.test'], NotificationService::getRecipients('tennis_booking_emails'));

        Setting::factory()->keyValue('admin_notification_emails', ['admin@hotel.test'])->create();
        $this->assertSame(['admin@hotel.test'], NotificationService::getRecipients('tennis_booking_emails'));

        EmailTemplate::factory()->recipients(['tpl@hotel.test'])->create(['key' => 'booking_admin_notification']);
        $this->assertSame(['tpl@hotel.test'], NotificationService::getTemplateRecipients('booking_admin_notification'));

        Setting::factory()->keyValue('tennis_booking_emails', 'courts@hotel.test')->create();
        $this->assertSame(['courts@hotel.test'], NotificationService::getRecipients('tennis_booking_emails'));
    }

    public function test_notify_admins_sends_each_admin_exactly_one_message(): void
    {
        Setting::factory()->keyValue('admin_notification_emails', 'one@hotel.test, two@hotel.test, three@hotel.test')->create();
        $booking = Booking::factory()->create();

        NotificationService::notifyAdmins(new BookingAdminNotification($booking));

        Mail::assertQueued(BookingAdminNotification::class, 3);
        foreach (['one@hotel.test', 'two@hotel.test', 'three@hotel.test'] as $email) {
            Mail::assertQueued(BookingAdminNotification::class, fn ($mail) => $mail->hasTo($email) && count($mail->to) === 1);
        }
    }

    public function test_queued_booking_mails_are_discarded_when_the_booking_is_deleted(): void
    {
        config(['queue.default' => 'database']);
        $booking = Booking::factory()->create();

        // Push through Mailable::queue() (bypassing the mail fake) into the database queue
        (new BookingConfirmed($booking))->to('guest@example.com')->queue(app('queue'));
        (new NewsletterWelcome('reader@example.com'))->to('reader@example.com')->queue(app('queue'));

        $payloads = DB::table('jobs')->orderBy('id')->pluck('payload')->map(fn ($p) => json_decode($p, true));

        $this->assertCount(2, $payloads);
        $this->assertSame(BookingConfirmed::class, $payloads[0]['displayName']);
        $this->assertTrue($payloads[0]['deleteWhenMissingModels']);
        $this->assertFalse($payloads[1]['deleteWhenMissingModels']);

        // When the worker runs after the booking was deleted, the job is dropped, not failed
        $booking->delete();
        $this->artisan('queue:work', ['--once' => true, '--queue' => 'default'])->assertSuccessful();

        $this->assertSame(1, DB::table('jobs')->count()); // only the newsletter job is left
        $this->assertSame(0, DB::table('failed_jobs')->count());
    }
}
