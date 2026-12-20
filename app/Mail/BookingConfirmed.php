<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmed extends Mailable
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
            subject: ($this->bookingLocale === 'mk' ? 'Резервацијата е потврдена - ' : 'Reservation Confirmed - ') . $this->booking->booking_reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-confirmed',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
