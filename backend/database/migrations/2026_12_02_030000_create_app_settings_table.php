<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        DB::table('app_settings')->insert([
            ['key' => 'notification_sound_enabled', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'notification_sound_type', 'value' => 'chime', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'notification_poll_seconds', 'value' => '30', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'app_title', 'value' => 'Trusted Supply Partner (TSP) — PT Sang Hyang Seri', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
