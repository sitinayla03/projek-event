<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function createCheckinEvent(User $owner): Event
{
    $category = Category::create(['name' => 'Seminar '.uniqid()]);

    return Event::create([
        'category_id' => $category->id,
        'created_by' => $owner->id,
        'name' => 'Event Check-in '.uniqid(),
        'start_at' => now()->subHour(),
        'end_at' => now()->addHours(2),
        'location' => 'Depok',
        'status' => 'published',
    ]);
}

test('halaman check-in menampilkan fitur kamera scan QR', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $event = createCheckinEvent($admin);

    $this->actingAs($admin)
        ->get(route('admin.checkin', $event))
        ->assertOk()
        ->assertSee('Mulai Kamera')
        ->assertSee('html5-qrcode', false)
        ->assertSee('id="reader"', false);
});

test('petugas dapat scan tiket peserta dengan QR yang valid', function () {
    $panitia = User::factory()->create(['role' => 'panitia']);
    $peserta = User::factory()->create(['role' => 'peserta']);
    $event = createCheckinEvent($panitia);
    $ticket = Ticket::create(['event_id' => $event->id, 'user_id' => $peserta->id]);

    $this->actingAs($panitia)
        ->postJson(route('admin.checkin.scan', $event), ['code' => $ticket->qrPayload(), 'mode' => 'checkin'])
        ->assertOk()
        ->assertJson(['ok' => true]);

    expect($ticket->fresh()->checked_in_at)->not->toBeNull()
        ->and($ticket->fresh()->status)->toBe('used');
});

test('scan ulang tiket yang sudah check-in ditolak', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $peserta = User::factory()->create(['role' => 'peserta']);
    $event = createCheckinEvent($admin);
    $ticket = Ticket::create(['event_id' => $event->id, 'user_id' => $peserta->id]);

    $this->actingAs($admin)
        ->postJson(route('admin.checkin.scan', $event), ['code' => $ticket->qrPayload(), 'mode' => 'checkin'])
        ->assertOk()
        ->assertJson(['ok' => true]);

    $this->actingAs($admin)
        ->postJson(route('admin.checkin.scan', $event), ['code' => $ticket->qrPayload(), 'mode' => 'checkin'])
        ->assertOk()
        ->assertJson(['ok' => false]);
});

test('QR dengan tanda tangan palsu ditolak', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $peserta = User::factory()->create(['role' => 'peserta']);
    $event = createCheckinEvent($admin);
    $ticket = Ticket::create(['event_id' => $event->id, 'user_id' => $peserta->id]);

    $this->actingAs($admin)
        ->postJson(route('admin.checkin.scan', $event), ['code' => $ticket->ticket_code.'|palsu', 'mode' => 'checkin'])
        ->assertOk()
        ->assertJson(['ok' => false]);

    expect($ticket->fresh()->checked_in_at)->toBeNull();
});

test('peserta tidak boleh mengakses fitur scan tiket', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $peserta = User::factory()->create(['role' => 'peserta']);
    $event = createCheckinEvent($admin);
    $ticket = Ticket::create(['event_id' => $event->id, 'user_id' => $peserta->id]);

    $this->actingAs($peserta)
        ->postJson(route('admin.checkin.scan', $event), ['code' => $ticket->qrPayload(), 'mode' => 'checkin'])
        ->assertForbidden();
});

test('panitia tidak boleh scan tiket event milik panitia lain', function () {
    $panitia = User::factory()->create(['role' => 'panitia']);
    $panitiaLain = User::factory()->create(['role' => 'panitia']);
    $peserta = User::factory()->create(['role' => 'peserta']);
    $event = createCheckinEvent($panitiaLain);
    $ticket = Ticket::create(['event_id' => $event->id, 'user_id' => $peserta->id]);

    $this->actingAs($panitia)
        ->postJson(route('admin.checkin.scan', $event), ['code' => $ticket->qrPayload(), 'mode' => 'checkin'])
        ->assertForbidden();
});
