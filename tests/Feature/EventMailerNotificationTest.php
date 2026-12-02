<?php

use App\Mail\EventNotification;
use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use App\Services\EventMailer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    Mail::fake();
    config()->set('services.event_notifications.staff_emails', ['staff@example.com']);

    $this->admin = User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.com', 'role' => 'admin']);
    $this->panitia = User::factory()->create(['name' => 'Panitia', 'email' => 'panitia@example.com', 'role' => 'panitia']);
    $this->peserta = User::factory()->create(['name' => 'Peserta', 'email' => 'peserta@example.com', 'role' => 'peserta']);

    $category = Category::create(['name' => 'Seminar']);
    $this->event = Event::create([
        'category_id' => $category->id, 'created_by' => $this->panitia->id, 'name' => 'Seminar Email',
        'start_at' => now()->addDay(), 'end_at' => now()->addDay()->addHours(2), 'location' => 'Depok',
        'status' => 'published',
    ]);
    $this->ticket = Ticket::create([
        'event_id' => $this->event->id, 'user_id' => $this->peserta->id, 'status' => 'active',
    ]);
});

test('pendaftaran mengirim konfirmasi ke peserta dan notifikasi ke admin serta panitia', function () {
    EventMailer::registered($this->event, $this->peserta, collect([$this->ticket]));

    Mail::assertSent(EventNotification::class, fn (EventNotification $mail): bool => $mail->hasTo('peserta@example.com'));

    Mail::assertSent(EventNotification::class, function (EventNotification $mail): bool {
        return $mail->subjectLine === 'Pendaftaran Baru – '.$this->event->name
            && $mail->hasTo('admin@example.com')
            && $mail->hasTo('panitia@example.com')
            && $mail->hasTo('staff@example.com');
    });
});

test('pengingat event dikirim ke peserta dan panitia', function () {
    EventMailer::reminder($this->event);

    Mail::assertSent(EventNotification::class, fn (EventNotification $mail): bool => $mail->hasTo('peserta@example.com'));

    Mail::assertSent(EventNotification::class, function (EventNotification $mail): bool {
        return $mail->heading === 'Pengingat Panitia ⏰'
            && $mail->hasTo('admin@example.com')
            && $mail->hasTo('panitia@example.com')
            && $mail->hasTo('staff@example.com');
    });
});

test('pembatalan event dikirim ke peserta dan panitia', function () {
    EventMailer::cancelled($this->event, collect([$this->peserta]));

    Mail::assertSent(EventNotification::class, fn (EventNotification $mail): bool => $mail->hasTo('peserta@example.com'));

    Mail::assertSent(EventNotification::class, function (EventNotification $mail): bool {
        return $mail->heading === 'Pembatalan Event'
            && $mail->hasTo('admin@example.com')
            && $mail->hasTo('panitia@example.com')
            && $mail->hasTo('staff@example.com');
    });
});

test('pembatalan tiket dikirim ke peserta dan panitia', function () {
    EventMailer::ticketCancelled($this->event, $this->peserta, $this->ticket);

    Mail::assertSent(EventNotification::class, fn (EventNotification $mail): bool => $mail->hasTo('peserta@example.com'));

    Mail::assertSent(EventNotification::class, function (EventNotification $mail): bool {
        return $mail->heading === 'Pembatalan Tiket'
            && $mail->hasTo('admin@example.com')
            && $mail->hasTo('panitia@example.com')
            && $mail->hasTo('staff@example.com');
    });
});
