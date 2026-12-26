<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    // Try again if the mail server fails.
    public $tries = 3;

    public $backoff = 60;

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
