<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dp_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('tsp_contracts')->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('farmer_id')->constrained('farmers')->cascadeOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('dp_no', 50)->unique();
            $table->decimal('requested_amount', 15, 2);
            $table->decimal('approved_amount', 15, 2)->nullable();
            $table->string('pl3_bpsb_no', 100)->nullable();
            $table->string('ba_negotiation_no', 100)->nullable();
            $table->enum('approval_status', [
                'pending_no',             // Menunggu verifikasi Divisi NO
                'pending_cash_committee', // Menunggu persetujuan Cash Committee
                'approved',               // Disetujui Cash Committee, siap transfer NO -> Cabang
                'transferred_to_branch',  // Ditransfer NO ke rekening Cabang
                'paid_to_farmer',         // Dibayarkan Cabang ke rekening Petani
                'rejected',               // Ditolak
            ])->default('pending_no');
            $table->date('disbursed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('dp_request_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dp_request_id')->constrained('dp_requests')->cascadeOnDelete();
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
        Schema::dropIfExists('dp_request_logs');
        Schema::dropIfExists('dp_requests');
    }
};
