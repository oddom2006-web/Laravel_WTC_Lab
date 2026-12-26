<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BookingMail extends Mailable
{
    public function __construct(
        public Booking $booking,
        public string $title,
        public string $intro,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->title.' (Booking #'.$this->booking->id.')');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.booking');
    }
}
