<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn('price');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['ticket_price', 'ticket_quota', 'capacity', 'max_per_user']);
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->unsignedInteger('capacity')->default(0)->after('address');
            $table->unsignedInteger('ticket_quota')->default(0)->after('capacity');
            $table->decimal('ticket_price', 12, 2)->default(0)->after('ticket_quota');
            $table->unsignedTinyInteger('max_per_user')->default(1)->after('ticket_price');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->decimal('price', 12, 2)->default(0)->after('user_id');
        });
    }
};
