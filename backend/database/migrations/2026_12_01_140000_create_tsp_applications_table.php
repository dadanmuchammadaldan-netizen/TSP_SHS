<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tsp_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('farmer_id')->constrained('farmers')->cascadeOnDelete();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('application_no', 40)->unique();
            $table->decimal('proposed_area_ha', 10, 2);
            $table->enum('proposed_tier', ['tsp_1', 'tsp_2', 'tsp_3', 'tsp_4'])->default('tsp_1');
            $table->string('variety', 120);
            $table->date('planned_plant_date');
            $table->date('planned_harvest_date');
            $table->unsignedSmallInteger('season_experience_count')->default(4);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('land_ownership_type', 30)->default('milik_sendiri'); // milik_sendiri | sewa
            $table->string('document_ktp_path')->nullable();
            $table->string('document_land_path')->nullable();
            $table->string('document_sptjm_path')->nullable();
            $table->string('geo_photo_path')->nullable();
            $table->enum('stage_status', [
                'cabang_review',      // Tahap 2: Verifikasi Awal Cabang
                'no_review',          // Tahap 3: Verifikasi & Usulan NO
                'scm_review',         // Tahap 4: Verifikasi SCM & Memo
                'dirkom_disposition', // Tahap 5: Disposisi Dirkom
                'scm_decree',         // Tahap 6: Surat Penetapan SCM
                'no_branch_decree',   // Tahap 7: Penetapan ke Cabang oleh NO
                'approved',           // Siap tanda tangan kontrak (Tahap 8)
                'contracted',         // Kontrak TSP aktif terbentuk
                'revision',           // Dikembalikan untuk perbaikan
                'rejected',           // Ditolak
            ])->default('cabang_review');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('tsp_application_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('tsp_applications')->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_role', 40)->nullable();
            $table->string('from_stage', 40);
            $table->string('to_stage', 40);
            $table->string('action', 30); // submit, approve, revision, reject, contract
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tsp_application_logs');
        Schema::dropIfExists('tsp_applications');
    }
};
