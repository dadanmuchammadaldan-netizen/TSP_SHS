@extends('layouts.admin')

@section('title', 'Pengajuan Mitra TSP')
@section('page_title', 'Pengajuan & Verifikasi Berjenjang TSP')

@section('content')
@php $canSubmit = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'staff_cabang']); @endphp
<div class="row g-4">
    @if($canSubmit)
        <div class="col-lg-4">
            <div class="shs-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle text-primary me-1"></i> Ajukan Calon Mitra TSP</h6>
                <form action="{{ route('applications.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Cabang</label>
                        <select name="branch_id" class="form-select form-select-sm" required>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Petani Terdaftar</label>
                        <select name="farmer_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Petani --</option>
                            @foreach($farmers as $farmer)
                                <option value="{{ $farmer->id }}">{{ $farmer->farmer_code }} — {{ $farmer->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Luas Tanam (Min. 10 Ha)</label>
                            <input type="number" step="0.01" min="10" name="proposed_area_ha" class="form-control form-control-sm" value="10" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Pengalaman (Min. 4 MT)</label>
                            <input type="number" min="4" name="season_experience_count" class="form-control form-control-sm" value="4" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Varietas Benih</label>
                        <input type="text" name="variety" class="form-control form-control-sm" placeholder="Contoh: Inpari 32" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Rencana Tanam</label>
                            <input type="date" name="planned_plant_date" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Rencana Panen</label>
                            <input type="date" name="planned_harvest_date" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Status Lahan</label>
                        <select name="land_ownership_type" class="form-select form-select-sm" required>
                            <option value="milik_sendiri">Lahan Milik Sendiri (Sertifikat/SPPT/Girik)</option>
                            <option value="sewa">Lahan Sewa (Surat Kerjasama/Kwitansi)</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Latitude (Geo-tag)</label>
                            <input type="text" name="latitude" class="form-control form-control-sm" placeholder="-6.351234">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Longitude (Geo-tag)</label>
                            <input type="text" name="longitude" class="form-control form-control-sm" placeholder="107.654321">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-shs-primary btn-sm w-100">Kirim Pengajuan TSP</button>
                </form>
            </div>
        </div>
    @endif

    <div class="{{ $canSubmit ? 'col-lg-8' : 'col-12' }}">
        <div class="shs-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-list-check text-primary me-1"></i> Daftar Pengajuan TSP</h6>
                <form action="{{ route('applications.index') }}" method="GET">
                    <select name="stage" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua Tahapan</option>
                        @foreach($stages as $key => $label)
                            <option value="{{ $key }}" {{ $stageFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>No. Pengajuan</th>
                        <th>Petani & Cabang</th>
                        <th>Luas & Tier</th>
                        <th>Varietas</th>
                        <th>Tahap Saat Ini</th>
                        <th class="text-end">Detail</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($applications as $app)
                        <tr>
                            <td class="small fw-bold">{{ $app->application_no }}</td>
                            <td>
                                <div class="fw-semibold">{{ $app->farmer?->full_name }}</div>
                                <small class="text-muted">{{ $app->branch?->name }}</small>
                            </td>
                            <td class="small">
                                <div>{{ number_format((float)$app->proposed_area_ha, 2) }} Ha</div>
                                <span class="badge badge-shs text-uppercase">{{ $app->proposed_tier }}</span>
                            </td>
                            <td class="small">{{ $app->variety }}</td>
                            <td>
                                <span class="badge {{ $app->stage_status === 'rejected' ? 'bg-danger' : ($app->stage_status === 'contracted' ? 'bg-success' : 'bg-primary-subtle text-primary') }}">
                                    {{ $app->stageLabel() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('applications.show', $app) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Belum ada pengajuan TSP.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
