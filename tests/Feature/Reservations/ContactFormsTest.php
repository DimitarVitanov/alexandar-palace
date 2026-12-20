<?php

namespace Tests\Feature\Reservations;

use App\Mail\CelebrationContactConfirmation;
use App\Mail\CelebrationContactReceived;
use App\Mail\CongressContactReceived;
use App\Mail\ContactRequestAdminNotification;
use App\Mail\ContactRequestReceived;
use App\Mail\NewsletterWelcome;
use App\Models\CelebrationContact;
use App\Models\CongressContact;
use App\Models\ContactRequest;
use App\Models\NewsletterSubscriber;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class ContactFormsTest extends ReservationTestCase
{
    public function test_congress_inquiry_goes_to_each_configured_recipient_once(): void
    {
        Setting::factory()->keyValue('congress_contact_emails', 'events@hotel.test, sales@hotel.test,events@hotel.test')->create();

        $this->post('/congress/contact', [
            'name' => 'Elena', 'email' => 'elena@example.com', 'subject' => 'Conference', 'message' => '200 people in May',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(1, CongressContact::count());
        Mail::assertQueued(CongressContactReceived::class, 2);
        Mail::assertQueued(CongressContactReceived::class, fn ($mail) => $mail->hasTo('events@hotel.test') && count($mail->to) === 1);
        Mail::assertQueued(CongressContactReceived::class, fn ($mail) => $mail->hasTo('sales@hotel.test') && count($mail->to) === 1);
    }

    public function test_congress_inquiry_falls_back_to_the_hotel_email_setting(): void
    {
        Setting::factory()->keyValue('email', 'info@hotel.test')->create();

        $this->post('/congress/contact', [
            'name' => 'Elena', 'email' => 'elena@example.com', 'subject' => 'Conference', 'message' => 'Hello',
        ])->assertSessionHasNoErrors();

        Mail::assertQueued(CongressContactReceived::class, 1);
        Mail::assertQueued(CongressContactReceived::class, fn ($mail) => $mail->hasTo('info@hotel.test'));
        Mail::assertNotQueued(CongressContactReceived::class, fn ($mail) => $mail->hasTo('vitanov1@yahoo.com'));
    }

    public function test_celebration_inquiry_notifies_admins_and_confirms_to_the_guest(): void
    {
        Setting::factory()->keyValue('celebration_contact_emails', ['weddings@hotel.test'])->create();

        $this->post('/celebrations/contact', [
            'name' => 'Ivan', 'email' => 'ivan@example.com', 'phone' => '070', 'event_date' => $this->date(100),
            'guests' => 200, 'event_type' => 'Wedding', 'message' => 'Saturday evening',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(1, CelebrationContact::count());
        Mail::assertQueued(CelebrationContactReceived::class, 1);
        Mail::assertQueued(CelebrationContactReceived::class, fn ($mail) => $mail->hasTo('weddings@hotel.test'));
        Mail::assertQueued(CelebrationContactConfirmation::class, fn ($mail) => $mail->hasTo('ivan@example.com'));
    }

    public function test_contact_form_notifies_guest_and_template_recipients(): void
    {
        Setting::factory()->keyValue('admin_notification_emails', 'a@hotel.test,b@hotel.test')->create();

        $this->post('/contacts', [
            'name' => 'Sara', 'email' => 'sara@example.com', 'message' => 'Parking?',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame(1, ContactRequest::count());
        Mail::assertQueued(ContactRequestReceived::class, 1);
        Mail::assertQueued(ContactRequestAdminNotification::class, 2);
        Mail::assertQueued(ContactRequestAdminNotification::class, fn ($mail) => $mail->hasTo('a@hotel.test') && count($mail->to) === 1);
        Mail::assertQueued(ContactRequestAdminNotification::class, fn ($mail) => $mail->hasTo('b@hotel.test') && count($mail->to) === 1);
    }

    public function test_newsletter_subscription(): void
    {
        $this->post('/newsletter/subscribe', ['email' => 'reader@example.com'])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertTrue(NewsletterSubscriber::where('email', 'reader@example.com')->value('is_active'));
        Mail::assertQueued(NewsletterWelcome::class, 1);
    }

    public function test_honeypot_rejects_every_public_form(): void
    {
        $forms = [
            '/congress/contact' => ['name' => 'Bot', 'email' => 'bot@example.com', 'subject' => 'x', 'message' => 'x'],
            '/celebrations/contact' => ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'x'],
            '/contacts' => ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'x'],
            '/newsletter/subscribe' => ['email' => 'bot@example.com'],
        ];

        foreach ($forms as $url => $data) {
            $this->post($url, $data + ['website' => 'http://spam.example'])->assertSessionHasErrors('website');
        }

        $this->assertSame(0, CongressContact::count() + CelebrationContact::count() + ContactRequest::count() + NewsletterSubscriber::count());
        Mail::assertNothingQueued();
    }

    public function test_public_forms_are_throttled_per_form(): void
    {
        $forms = [
            '/congress/contact' => ['name' => 'A', 'email' => 'a@example.com', 'subject' => 'x', 'message' => 'x'],
            '/celebrations/contact' => ['name' => 'A', 'email' => 'a@example.com', 'message' => 'x'],
            '/contacts' => ['name' => 'A', 'email' => 'a@example.com', 'message' => 'x'],
            '/newsletter/subscribe' => ['email' => 'a@example.com'],
        ];

        foreach ($forms as $url => $data) {
            for ($i = 0; $i < 10; $i++) {
                $this->post($url, $data)->assertRedirect();
            }

            $this->post($url, $data)->assertStatus(429);
        }

        $this->assertSame(10, CongressContact::count());
        $this->assertSame(10, ContactRequest::count());
    }
}
