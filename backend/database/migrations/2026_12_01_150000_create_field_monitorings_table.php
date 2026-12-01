<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('field_monitorings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('tsp_contracts')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('inspector_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('activity_date');
            $table->string('crop_stage', 100); // Vegetatif, Generatif, Siap Panen
            $table->string('crop_condition', 100); // Baik, Perlu Perhatian, Terkendala
            $table->decimal('estimated_yield_ton', 10, 2)->default(0);
            $table->boolean('ready_for_harvest')->default(false);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('photo_path')->nullable();
            $table->text('findings_and_followup')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_monitorings');
    }
};
