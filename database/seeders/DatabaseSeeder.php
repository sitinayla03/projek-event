<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo: password semuanya "password".
        User::updateOrCreate(
            ['email' => 'admin@eventhub.test'],
            ['name' => 'Admin Demo', 'password' => 'password', 'role' => 'admin'],
        );

        $panitia = User::updateOrCreate(
            ['email' => 'panitia@eventhub.test'],
            ['name' => 'Panitia Demo', 'password' => 'password', 'role' => 'panitia'],
        );

        $peserta = User::updateOrCreate(
            ['email' => 'peserta@eventhub.test'],
            ['name' => 'Peserta Demo', 'password' => 'password', 'role' => 'peserta'],
        );

        $cats = collect(['Musik', 'Seminar', 'Workshop', 'Olahraga', 'Pameran'])
            ->mapWithKeys(fn ($n) => [$n => Category::firstOrCreate(['name' => $n])]);

        $samples = [
            ['Jakarta Music Fest', 'Musik', 'Gelora Bung Karno', 10],
            ['Seminar Teknologi AI', 'Seminar', 'Balai Kartini', 5],
            ['Workshop Laravel', 'Workshop', 'Co-working Depok', 3],
            ['Fun Run 5K', 'Olahraga', 'Margonda Raya', 7],
        ];

        $demoEvent = null;
        foreach ($samples as [$name, $cat, $loc, $days]) {
            $event = Event::firstOrCreate(
                ['name' => $name],
                [
                    'category_id' => $cats[$cat]->id, 'created_by' => $panitia->id,
                    'description' => "Ikuti $name bersama ribuan peserta lainnya. Daftar sekarang dan dapatkan tiket digital ber-QR Code.",
                    'start_at' => now()->addDays($days)->setTime(9, 0), 'end_at' => now()->addDays($days)->setTime(17, 0),
                    'location' => $loc, 'address' => "$loc, Indonesia", 'status' => 'published',
                ],
            );

            $demoEvent ??= $event;
        }

        // Tiket contoh agar fitur scan QR bisa langsung dicoba dari akun peserta demo.
        Ticket::firstOrCreate(
            ['event_id' => $demoEvent->id, 'user_id' => $peserta->id],
            ['status' => 'active'],
        );
    }
}
