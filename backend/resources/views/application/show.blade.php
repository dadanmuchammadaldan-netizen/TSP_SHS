@extends('layouts.admin')

@section('title', 'Detail Pengajuan ' . $application->application_no)
@section('page_title', 'Detail Pengajuan TSP — ' . $application->application_no)

@section('content')
<div class="mb-3">
    <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="shs-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $application->farmer?->full_name }}</h5>
                    <div class="text-muted small">{{ $application->branch?->name }} • Kode Petani: {{ $application->farmer?->farmer_code }}</div>
                </div>
                <span class="badge bg-primary fs-6">{{ $application->stageLabel() }}</span>
            </div>

            <div class="row g-3 small border-top pt-3">
                <div class="col-md-4">
                    <div class="text-muted">Luas Tanam</div>
                    <div class="fw-bold">{{ number_format((float)$application->proposed_area_ha, 2) }} Ha ({{ strtoupper($application->proposed_tier) }})</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Varietas</div>
                    <div class="fw-bold">{{ $application->variety }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Pengalaman Kerjasama</div>
                    <div class="fw-bold">{{ $application->season_experience_count }} Musim Tanam</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Rencana Tanam</div>
                    <div class="fw-bold">{{ $application->planned_plant_date->format('d M Y') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Rencana Panen</div>
                    <div class="fw-bold">{{ $application->planned_harvest_date->format('d M Y') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Koordinat Geo-tagging</div>
                    <div class="fw-bold">{{ $application->latitude ?? '-' }}, {{ $application->longitude ?? '-' }}</div>
                </div>
            </div>
        </div>

        @if($canAct)
            <div class="shs-card p-4 mb-4 border-primary">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-check2-square me-1"></i> Tindakan Verifikasi Anda ({{ $actor->roleLabel() }})</h6>
                <form action="{{ route('applications.action', $application) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Verifikasi / Disposisi</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Tambahkan catatan hasil pemeriksaan..."></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="approve" class="btn btn-shs-green btn-sm">
                            <i class="bi bi-check-lg"></i> Setujui & Lanjutkan
                        </button>
                        <button type="submit" name="action" value="revision" class="btn btn-warning btn-sm">
                            <i class="bi bi-arrow-counterclockwise"></i> Kembalikan Revisi
                        </button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin menolak pengajuan ini?')">
                            <i class="bi bi-x-lg"></i> Tolak
                        </button>
                    </div>
                </form>
            </div>
        @endif

        @if($application->stage_status === 'approved' && in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang']))
            <div class="shs-card p-4 mb-4 border-success">
                <h6 class="fw-bold text-success mb-3"><i class="bi bi-file-earmark-text me-1"></i> Tahap 8: Terbitkan Kontrak TSP</h6>
                <form action="{{ route('contracts.store', $application) }}" method="POST">
                    @csrf
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Luas Kontrak (Ha)</label>
                            <input type="number" step="0.01" name="contracted_area_ha" value="{{ $application->proposed_area_ha }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Harga Sepakat (Rp/kg)</label>
                            <input type="number" step="1" name="agreed_price_per_kg" value="6500" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Hutang Benih Sumber (Rp)</label>
                            <input type="number" step="1" name="seed_debt_amount" value="0" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tanggal Tanda Tangan</label>
                            <input type="date" name="signed_at" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Catatan Kontrak</label>
                            <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan kesepakatan...">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-shs-green btn-sm">Terbitkan Kontrak TSP Aktif</button>
                </form>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-1"></i> Riwayat Tahapan (Audit Trail)</h6>
            <div class="list-group list-group-flush">
                @foreach($application->logs as $log)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold small text-uppercase">{{ $log->action }} ({{ $log->actor_role }})</span>
                            <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <div class="small text-primary">{{ $log->from_stage }} &rarr; {{ $log->to_stage }}</div>
                        @if($log->notes)
                            <div class="small text-muted mt-1">{{ $log->notes }}</div>
                        @endif
                        <div class="small text-secondary">Oleh: {{ $log->actor?->name ?? 'Sistem' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
