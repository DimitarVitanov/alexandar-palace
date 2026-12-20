<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingAdminNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Discard the queued email if its booking/inquiry was deleted before it was sent.
     */
    public $deleteWhenMissingModels = true;

    public function __construct(public Booking $booking)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[ADMIN] New Booking Request - ' . $this->booking->booking_reference . ' - ' . $this->booking->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-admin-notification',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
