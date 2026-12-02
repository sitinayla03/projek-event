<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function createQrEvent(User $owner): Event
{
    $category = Category::create(['name' => 'Event QR '.uniqid()]);

    return Event::create([
        'category_id' => $category->id,
        'created_by' => $owner->id,
        'name' => 'Event QR '.uniqid(),
        'start_at' => now()->addDay(),
        'end_at' => now()->addDay()->addHours(2),
        'location' => 'Jakarta',
        'status' => 'published',
    ]);
}

test('peserta dapat melihat dan mengunduh QR code tiketnya', function () {
    $peserta = User::factory()->create(['role' => 'peserta']);
    $event = createQrEvent($peserta);
    $ticket = Ticket::create(['event_id' => $event->id, 'user_id' => $peserta->id]);

    $this->actingAs($peserta)
        ->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Tunjukkan QR Code', false)
        ->assertSee(route('tickets.qr', $ticket), false);

    $this->actingAs($peserta)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee(route('tickets.qr', $ticket), false);

    $qr = $this->actingAs($peserta)->get(route('tickets.qr', $ticket));
    $qr->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml');

    expect($qr->getContent())
        ->toContain('<svg')
        ->toBe((string) $ticket->qrSvg(600));

    expect($ticket->qrPng())->toStartWith("\x89PNG\r\n\x1a\n");

    $this->actingAs($peserta)
        ->get(route('tickets.qr', ['ticket' => $ticket, 'download' => 1]))
        ->assertOk()
        ->assertDownload("qr-{$ticket->ticket_code}.svg");
});

test('peserta lain tidak dapat mengakses QR code tiket', function () {
    $pemilik = User::factory()->create(['role' => 'peserta']);
    $pesertaLain = User::factory()->create(['role' => 'peserta']);
    $event = createQrEvent($pemilik);
    $ticket = Ticket::create(['event_id' => $event->id, 'user_id' => $pemilik->id]);

    $this->actingAs($pesertaLain)
        ->get(route('tickets.qr', $ticket))
        ->assertForbidden();
});

test('panitia dapat mengakses QR code tiket peserta', function () {
    $panitia = User::factory()->create(['role' => 'panitia']);
    $peserta = User::factory()->create(['role' => 'peserta']);
    $event = createQrEvent($panitia);
    $ticket = Ticket::create(['event_id' => $event->id, 'user_id' => $peserta->id]);

    $this->actingAs($panitia)
        ->get(route('tickets.qr', $ticket))
        ->assertOk();
});
