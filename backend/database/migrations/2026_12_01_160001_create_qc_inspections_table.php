<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qc_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->unique()->constrained('harvest_deliveries')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('inspector_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('moisture_pct', 5, 2);
            $table->decimal('purity_pct', 5, 2);
            $table->decimal('germination_pct', 5, 2)->nullable();
            $table->decimal('accepted_weight_kg', 12, 2);
            $table->decimal('rafaksi_price_per_kg', 12, 2);
            $table->enum('qc_result', ['passed', 'rafaksi', 'rejected'])->default('passed');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qc_inspections');
    }
};
