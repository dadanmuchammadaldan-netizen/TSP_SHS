@extends('layouts.admin')

@section('title', 'Detail Pengajuan ' . $application->application_no)
@section('page_title', 'Detail Pengajuan TSP — ' . $application->application_no)

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
    </a>
    <a href="{{ route('applications.print', $application) }}" target="_blank" class="btn btn-sm btn-shs-primary">
        <i class="fas fa-print mr-1"></i> Cetak Formulir Pengajuan
    </a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card card-outline card-shs">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="font-weight-bold mb-0">{{ $application->farmer?->full_name }}</h5>
                    <small class="text-muted">{{ $application->branch?->name }} • Kode Petani: {{ $application->farmer?->farmer_code }}</small>
                </div>
                <span class="badge badge-primary ml-auto p-2">{{ $application->stageLabel() }}</span>
            </div>
            <div class="card-body">
                <div class="row small">
                    <div class="col-md-4 mb-2">
                        <div class="text-muted">Luas Tanam</div>
                        <div class="font-weight-bold">{{ number_format((float)$application->proposed_area_ha, 2) }} Ha ({{ strtoupper($application->proposed_tier) }})</div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="text-muted">Varietas</div>
                        <div class="font-weight-bold">{{ $application->variety }}</div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="text-muted">Pengalaman Kerjasama</div>
                        <div class="font-weight-bold">{{ $application->season_experience_count }} Musim Tanam</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">Rencana Tanam</div>
                        <div class="font-weight-bold">{{ $application->planned_plant_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">Rencana Panen</div>
                        <div class="font-weight-bold">{{ $application->planned_harvest_date->format('d M Y') }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">Koordinat Geo-tagging</div>
                        <div class="font-weight-bold">{{ $application->latitude ?? '-' }}, {{ $application->longitude ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($canAct)
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-check-square text-primary mr-1"></i> Verifikasi Anda ({{ $actor->roleLabel() }})</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('applications.action', $application) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="small font-weight-bold">Catatan Verifikasi / Disposisi</label>
                            <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Tambahkan catatan hasil pemeriksaan..."></textarea>
                        </div>
                        <button type="submit" name="action" value="approve" class="btn btn-shs-green btn-sm">
                            <i class="fas fa-check mr-1"></i> Setujui & Lanjutkan
                        </button>
                        <button type="submit" name="action" value="revision" class="btn btn-warning btn-sm">
                            <i class="fas fa-undo mr-1"></i> Kembalikan Revisi
                        </button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin menolak pengajuan ini?')">
                            <i class="fas fa-times mr-1"></i> Tolak
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if($application->stage_status === 'approved' && in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang']))
            <div class="card card-outline card-shs-green">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold text-success"><i class="fas fa-file-contract mr-1"></i> Tahap 8: Terbitkan Kontrak TSP</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('contracts.store', $application) }}" method="POST">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="small font-weight-bold">Luas Kontrak (Ha)</label>
                                <input type="number" step="0.01" name="contracted_area_ha" value="{{ $application->proposed_area_ha }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="small font-weight-bold">Harga Sepakat (Rp/kg)</label>
                                <input type="number" step="1" name="agreed_price_per_kg" value="6500" class="form-control form-control-sm" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="small font-weight-bold">Hutang Benih Sumber (Rp)</label>
                                <input type="number" step="1" name="seed_debt_amount" value="0" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label class="small font-weight-bold">Tanggal Tanda Tangan</label>
                                <input type="date" name="signed_at" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="form-group col-md-8">
                                <label class="small font-weight-bold">Catatan Kontrak</label>
                                <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan kesepakatan...">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-shs-green btn-sm">Terbitkan Kontrak TSP Aktif</button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card card-outline card-shs">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-history text-primary mr-1"></i> Riwayat Tahapan</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($application->logs as $log)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span class="font-weight-bold small text-uppercase">{{ $log->action }} ({{ $log->actor_role }})</span>
                                <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="small text-primary">{{ $log->from_stage }} &rarr; {{ $log->to_stage }}</div>
                            @if($log->notes)
                                <div class="small text-muted mt-1">{{ $log->notes }}</div>
                            @endif
                            <div class="small text-secondary">Oleh: {{ $log->actor?->name ?? 'Sistem' }}</div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
