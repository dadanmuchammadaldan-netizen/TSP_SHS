<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hcm_user_id')->unique();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('name');
            $table->string('username')->nullable()->index();
            $table->string('email')->index();
            $table->string('npp')->nullable();
            $table->string('hcm_unit')->nullable();
            $table->string('hcm_jabatan')->nullable();
            $table->enum('role_tsp', [
                'superadmin',
                'admin_cabang',
                'kepala_cabang',
                'staff_cabang',
                'qc',
                'no',
                'scm',
                'dirkom',
                'cash_committee',
                'keuangan',
            ])->default('staff_cabang');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_synced_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
