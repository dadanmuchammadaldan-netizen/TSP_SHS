@extends('layouts.admin')

@section('title', 'Monitoring Tanam')
@section('page_title', 'Pengawalan & Monitoring Tanam (Format Agrofarm)')

@section('content')
@php $canLog = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'staff_cabang']); @endphp
<div class="row g-4">
    @if($canLog)
        <div class="col-lg-4">
            <div class="shs-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-geo-alt text-success me-1"></i> Catat Monitoring Lapangan</h6>
                <form action="{{ route('monitorings.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kontrak TSP Aktif</label>
                        <select name="contract_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kontrak --</option>
                            @foreach($contracts as $c)
                                <option value="{{ $c->id }}">{{ $c->contract_no }} — {{ $c->farmer?->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tanggal Kegiatan</label>
                            <input type="date" name="activity_date" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Estimasi Hasil (Ton)</label>
                            <input type="number" step="0.01" name="estimated_yield_ton" value="50" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Fase Tanaman</label>
                            <select name="crop_stage" class="form-select form-select-sm" required>
                                <option value="Tanam / Vegetatif">Tanam / Vegetatif</option>
                                <option value="Generatif">Generatif</option>
                                <option value="Siap Panen">Siap Panen</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Kondisi Tanaman</label>
                            <select name="crop_condition" class="form-select form-select-sm" required>
                                <option value="Baik">Baik</option>
                                <option value="Perlu Perhatian">Perlu Perhatian</option>
                                <option value="Terkendala">Terkendala</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Latitude</label>
                            <input type="text" name="latitude" class="form-control form-control-sm" placeholder="-6.3512">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Longitude</label>
                            <input type="text" name="longitude" class="form-control form-control-sm" placeholder="107.6543">
                        </div>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="ready_for_harvest" value="1" id="ready_for_harvest">
                        <label class="form-check-label small fw-semibold text-success" for="ready_for_harvest">Tanaman Siap Panen (Layak Verifikasi DP)</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Temuan & Tindak Lanjut</label>
                        <textarea name="findings_and_followup" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-shs-green btn-sm w-100">Simpan Log Lapangan</button>
                </form>
            </div>
        </div>
    @endif

    <div class="{{ $canLog ? 'col-lg-8' : 'col-12' }}">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-journal-check text-primary me-1"></i> Riwayat Pengawalan Lapangan</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Kontrak & Petani</th>
                        <th>Fase & Kondisi</th>
                        <th>Est. Hasil</th>
                        <th>Siap Panen?</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($monitorings as $m)
                        <tr>
                            <td class="small">{{ $m->activity_date->format('d M Y') }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $m->contract?->contract_no }}</div>
                                <small class="text-muted">{{ $m->contract?->farmer?->full_name }} ({{ $m->branch?->code }})</small>
                            </td>
                            <td class="small">
                                <div>{{ $m->crop_stage }}</div>
                                <span class="badge badge-shs">{{ $m->crop_condition }}</span>
                            </td>
                            <td class="fw-semibold">{{ number_format((float)$m->estimated_yield_ton, 2) }} Ton</td>
                            <td>
                                <span class="badge {{ $m->ready_for_harvest ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $m->ready_for_harvest ? 'Siap Panen' : 'Belum' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada catatan monitoring lapangan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
