<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tsp_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained('tsp_applications')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('farmer_id')->constrained('farmers')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('contract_no', 50)->unique();
            $table->decimal('contracted_area_ha', 10, 2);
            $table->decimal('agreed_price_per_kg', 12, 2);
            $table->decimal('max_dp_amount', 15, 2)->default(0);
            $table->decimal('seed_debt_amount', 15, 2)->default(0);
            $table->date('signed_at');
            $table->enum('status', ['active', 'completed', 'defaulted'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tsp_contracts');
    }
};
