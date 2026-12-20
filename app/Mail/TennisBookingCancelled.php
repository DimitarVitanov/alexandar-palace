<?php

namespace App\Mail;

use App\Models\TennisCourtBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TennisBookingCancelled extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Discard the queued email if its booking was deleted before it was sent.
     */
    public $deleteWhenMissingModels = true;

    public function __construct(
        public TennisCourtBooking $booking,
        public string $mailLocale = 'en'
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->mailLocale === 'mk'
            ? 'Вашата резервација е откажана - Александар Палас'
            : 'Your Booking Has Been Cancelled - Aleksandar Palace';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tennis-booking-cancelled',
            with: ['locale' => $this->mailLocale],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
