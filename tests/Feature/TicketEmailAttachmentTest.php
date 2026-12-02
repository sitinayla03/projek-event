<?php

use App\Mail\EventNotification;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Tests\TestCase;

uses(TestCase::class);

function makeEmailTicket(): Ticket
{
    $event = new Event([
        'name' => 'Event Test',
        'event_code' => 'EVT123',
        'start_at' => '2027-01-01 10:00:00',
        'location' => 'Jakarta',
    ]);
    $user = new User(['name' => 'Peserta Test', 'email' => 'peserta@example.com']);
    $ticket = new Ticket(['status' => 'active']);
    $ticket->setAttribute('id', 1);
    $ticket->setAttribute('ticket_code', 'TKT-TEST123');
    $ticket->setRelation('event', $event);
    $ticket->setRelation('user', $user);

    return $ticket;
}

test('ticket emails include a pdf attachment with its qr code', function () {
    $ticket = makeEmailTicket();
    $mail = new EventNotification('Tiket Digital', 'Tiket Digital Anda', [], $ticket);
    $attachment = $mail->attachments()[0];
    $pdf = $attachment->attachWith(
        fn ($path) => $path,
        fn ($data) => $data(),
    );
    $pdfHtml = view('emails.ticket-pdf', compact('ticket'))->render();

    expect($attachment->as)->toBe('tiket-TKT-TEST123.pdf')
        ->and($attachment->mime)->toBe('application/pdf')
        ->and($pdf)->toStartWith('%PDF')
        ->and($pdfHtml)->toContain('<svg')
        ->and($pdfHtml)->toContain('TKT-TEST123');
});

test('ticket emails embed the qr code image in the email body', function () {
    $ticket = makeEmailTicket();

    Mail::to('peserta@example.com')->send(
        new EventNotification('Tiket Digital', 'Tiket Digital Anda', ['Tunjukkan QR Code ini saat check-in.'], $ticket),
    );

    $messages = Mail::getSymfonyTransport()->messages();

    expect($messages)->toHaveCount(1);

    $rawMessage = $messages->last()->toString();

    expect($rawMessage)
        ->toContain('Content-Type: image/png')
        ->toContain('Content-Disposition: inline')
        ->toContain('Content-ID:');
});
