<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });

        Schema::create('events', function (Blueprint $t) {
            $t->id();                                   // ID event otomatis
            $t->string('event_code')->unique();         // kode event unik
            $t->foreignId('category_id')->constrained();
            $t->foreignId('created_by')->constrained('users');
            $t->string('name');
            $t->text('description')->nullable();
            $t->string('poster')->nullable();
            $t->dateTime('start_at');
            $t->dateTime('end_at');
            $t->string('location');
            $t->string('address')->nullable();
            $t->unsignedInteger('capacity');            // kapasitas maksimal pengunjung
            $t->unsignedInteger('ticket_quota');        // jumlah tiket yang dijual
            $t->decimal('ticket_price', 12, 2)->default(0); // 0 = gratis
            $t->unsignedTinyInteger('max_per_user')->default(1); // batas maksimal tiket per akun
            $t->string('status')->default('draft');
            $t->timestamp('reminder_sent_at')->nullable();
            $t->timestamps();
        });

        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->string('ticket_code')->unique();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->decimal('price', 12, 2)->default(0);
            $t->string('status')->default('active');    // active | used | cancelled
            $t->timestamp('checked_in_at')->nullable();
            $t->timestamp('checked_out_at')->nullable();
            $t->timestamps();
        });

        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->text('comment')->nullable();
            $t->timestamps();
            $t->unique(['event_id', 'user_id']);
        });

        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action');
            $t->text('description');
            $t->string('ip_address')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['activity_logs', 'reviews', 'tickets', 'events', 'categories'] as $t) Schema::dropIfExists($t);
    }
};
