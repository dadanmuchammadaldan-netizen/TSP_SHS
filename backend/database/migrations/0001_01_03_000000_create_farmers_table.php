<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('farmer_code', 30)->unique();
            $table->string('full_name');
            $table->string('nik', 20)->nullable();
            $table->string('npwp', 30)->nullable();
            $table->string('phone_wa', 25)->unique();
            $table->string('password');
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account_number', 50)->nullable();
            $table->string('bank_account_name')->nullable();
            $table->text('address')->nullable();
            $table->decimal('total_land_area_ha', 10, 2)->default(0);
            $table->enum('supplier_category', [
                'reguler',
                'tsp_1',
                'tsp_2',
                'tsp_3',
                'tsp_4',
            ])->default('tsp_1');
            $table->enum('status', ['active', 'inactive', 'blacklisted'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
