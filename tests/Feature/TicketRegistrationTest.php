<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('pendaftaran berhasil tanpa kuota atau batas tiket', function () {
    Mail::fake();

    $user = User::factory()->create(['role' => 'peserta']);
    $category = Category::create(['name' => 'Seminar']);
    $event = Event::create([
        'category_id' => $category->id, 'created_by' => $user->id, 'name' => 'Event Tanpa Batas',
        'start_at' => now()->addDay(), 'end_at' => now()->addDay()->addHours(2),
        'location' => 'Depok', 'status' => 'published',
    ]);

    $this->actingAs($user)->post(route('tickets.store', $event), ['quantity' => 3])
        ->assertRedirect(route('tickets.index'));

    expect($user->tickets()->where('event_id', $event->id)->count())->toBe(3);
});
