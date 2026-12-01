<?php

namespace App\Models\Application;

use App\Models\Branch\Branch;
use App\Models\Contract\TspContract;
use App\Models\Farmer\Farmer;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TspApplication extends Model
{
    public const STAGES = [
        'cabang_review' => '2. Verifikasi Awal Cabang',
        'no_review' => '3. Verifikasi & Usulan Divisi NO',
        'scm_review' => '4. Verifikasi SCM & Memo Dirkom',
        'dirkom_disposition' => '5. Disposisi Direksi (Dirkom)',
        'scm_decree' => '6. Surat Penetapan SCM',
        'no_branch_decree' => '7. Penetapan ke Cabang (NO)',
        'approved' => '8. Siap Tanda Tangan Kontrak',
        'contracted' => '8. Kontrak TSP Aktif',
        'revision' => 'Dikembalikan untuk Perbaikan',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'branch_id',
        'farmer_id',
        'submitted_by',
        'application_no',
        'proposed_area_ha',
        'proposed_tier',
        'variety',
        'planned_plant_date',
        'planned_harvest_date',
        'season_experience_count',
        'latitude',
        'longitude',
        'land_ownership_type',
        'document_ktp_path',
        'document_land_path',
        'document_sptjm_path',
        'geo_photo_path',
        'stage_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'proposed_area_ha' => 'decimal:2',
            'planned_plant_date' => 'date',
            'planned_harvest_date' => 'date',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class, 'farmer_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(TspApplicationLog::class, 'application_id')->latest('id');
    }

    public function contract(): HasOne
    {
        return $this->hasOne(TspContract::class, 'application_id');
    }

    public function stageLabel(): string
    {
        return self::STAGES[$this->stage_status] ?? $this->stage_status;
    }
}
