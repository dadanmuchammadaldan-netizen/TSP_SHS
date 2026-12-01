<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('tsp_contracts')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('farmer_id')->constrained('farmers')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('settlement_no', 50)->unique();
            $table->decimal('total_accepted_kg', 12, 2);
            $table->decimal('gross_cbks_value', 15, 2);
            $table->decimal('seed_debt_deduction', 15, 2)->default(0);
            $table->decimal('dp_deduction', 15, 2)->default(0);
            $table->decimal('net_settlement_amount', 15, 2);
            $table->enum('status', [
                'pending_no',
                'pending_cash_committee',
                'approved',
                'paid',
                'rejected',
            ])->default('pending_no');
            $table->date('paid_at')->nullable();
            $table->unsignedTinyInteger('performance_rating')->nullable(); // 1-5 bintang
            $table->text('evaluation_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('settlement_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('settlement_id')->constrained('settlements')->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_role', 40)->nullable();
            $table->string('from_status', 40);
            $table->string('to_status', 40);
            $table->string('action', 30);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settlement_logs');
        Schema::dropIfExists('settlements');
    }
};
