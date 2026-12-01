<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harvest_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('tsp_contracts')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('farmer_id')->constrained('farmers')->cascadeOnDelete();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('bastb_no', 50)->unique();
            $table->date('delivery_date');
            $table->decimal('gross_weight_kg', 12, 2);
            $table->decimal('tare_weight_kg', 12, 2)->default(0);
            $table->decimal('net_weight_kg', 12, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harvest_deliveries');
    }
};
