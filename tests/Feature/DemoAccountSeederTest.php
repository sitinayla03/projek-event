<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('seeder membuat akun demo admin panitia dan peserta', function () {
    $this->seed();

    $admin = User::where('email', 'admin@eventhub.test')->first();
    $panitia = User::where('email', 'panitia@eventhub.test')->first();
    $peserta = User::where('email', 'peserta@eventhub.test')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe('admin')
        ->and($panitia)->not->toBeNull()
        ->and($panitia->role)->toBe('panitia')
        ->and($peserta)->not->toBeNull()
        ->and($peserta->role)->toBe('peserta')
        ->and(Hash::check('password', $peserta->password))->toBeTrue()
        ->and($peserta->tickets()->count())->toBe(1);
});

test('seeder aman dijalankan berulang kali tanpa membuat data ganda', function () {
    $this->seed();
    $this->seed();

    expect(User::count())->toBe(3)
        ->and(Category::count())->toBe(5)
        ->and(Event::count())->toBe(4)
        ->and(Ticket::count())->toBe(1);
});

test('halaman login menampilkan akun demo', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Akun Demo')
        ->assertSee('admin@eventhub.test')
        ->assertSee('panitia@eventhub.test')
        ->assertSee('peserta@eventhub.test');
});
