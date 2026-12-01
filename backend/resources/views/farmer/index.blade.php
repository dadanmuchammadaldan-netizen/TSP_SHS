@extends('layouts.admin')

@section('title', 'Petani Mitra TSP')
@section('page_title', 'Manajemen Akun Petani Mitra TSP')

@section('content')
<div class="row g-4">
    @if(in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang']))
        <div class="col-lg-4">
            <div class="shs-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-person-plus text-success me-1"></i> Daftarkan Akun Petani</h6>
                <form action="{{ route('farmers.store') }}" method="POST">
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
                        <label class="form-label small fw-semibold">Nama Lengkap Petani</label>
                        <input type="text" name="full_name" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">NIK (e-KTP)</label>
                            <input type="text" name="nik" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">NPWP</label>
                            <input type="text" name="npwp" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">No. WhatsApp Aktif (Login)</label>
                        <input type="text" name="phone_wa" class="form-control form-control-sm" placeholder="0812xxxxxxxx" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Password Awal</label>
                        <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Luas Lahan (Ha)</label>
                            <input type="number" step="0.01" name="total_land_area_ha" class="form-control form-control-sm" value="10" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Kategori Mitra</label>
                            <select name="supplier_category" class="form-select form-select-sm" required>
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Lahan / Domisili</label>
                        <textarea name="address" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-shs-green btn-sm w-100">Daftarkan Petani</button>
                </form>
            </div>
        </div>
    @endif

    <div class="{{ in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang']) ? 'col-lg-8' : 'col-12' }}">
        <div class="shs-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-people text-success me-1"></i> Daftar Petani Mitra</h6>
                @if($actor->isCentralRole())
                    <form action="{{ route('farmers.index') }}" method="GET" class="d-flex gap-2">
                        <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ (string)$branchFilter === (string)$branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama & No. WA</th>
                        <th>Cabang</th>
                        <th>Luas (Ha)</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($farmers as $farmer)
                        <tr>
                            <td class="small fw-semibold">{{ $farmer->farmer_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $farmer->full_name }}</div>
                                <small class="text-muted"><i class="bi bi-whatsapp text-success"></i> {{ $farmer->phone_wa }}</small>
                            </td>
                            <td class="small">{{ $farmer->branch?->name }}</td>
                            <td class="fw-semibold">{{ number_format((float)$farmer->total_land_area_ha, 2) }} Ha</td>
                            <td><span class="badge badge-shs text-uppercase">{{ $farmer->supplier_category }}</span></td>
                            <td>
                                <span class="badge {{ $farmer->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($farmer->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Belum ada data petani pada cabang ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
