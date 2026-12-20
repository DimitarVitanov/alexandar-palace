<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingCancelled extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Discard the queued email if its booking/inquiry was deleted before it was sent.
     */
    public $deleteWhenMissingModels = true;

    public function __construct(public Booking $booking, public string $bookingLocale = 'en')
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: ($this->bookingLocale === 'mk' ? 'Известување за резервацијата - ' : 'Reservation Update - ') . $this->booking->booking_reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-cancelled',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
