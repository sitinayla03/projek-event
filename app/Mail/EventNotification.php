<?php

namespace App\Mail;

use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Attachment, Content, Envelope};

class EventNotification extends Mailable
{
    public function __construct(
        public string $subjectLine,
        public string $heading,
        public array $lines,
        public ?Ticket $ticket = null,
    ) {}

    public function envelope(): Envelope { return new Envelope(subject: $this->subjectLine); }
    public function content(): Content { return new Content(view: 'emails.notification'); }

    public function attachments(): array
    {
        if (! $this->ticket) {
            return [];
        }

        $ticket = $this->ticket;

        return [
            Attachment::fromData(
                fn (): string => Pdf::loadView('emails.ticket-pdf', ['ticket' => $ticket])->output(),
                "tiket-{$ticket->ticket_code}.pdf",
            )->withMime('application/pdf'),
        ];
    }
}
