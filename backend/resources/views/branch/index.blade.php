@extends('layouts.admin')

@section('title', 'Master Cabang')
@section('page_title', 'Master Cabang PT Sang Hyang Seri')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle text-primary me-1"></i> Tambah Cabang Baru</h6>
            <form action="{{ route('branches.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kode Cabang</label>
                    <input type="text" name="code" class="form-control form-control-sm" placeholder="Contoh: SKM, JTG, PAP" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Cabang</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Cabang Sukamandi" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Wilayah / Provinsi</label>
                    <input type="text" name="region" class="form-control form-control-sm" placeholder="Contoh: Jawa Barat">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kata Kunci Unit HCM</label>
                    <input type="text" name="hcm_unit_keyword" class="form-control form-control-sm" placeholder="Untuk auto-match unit dari DB hcm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat</label>
                    <textarea name="address" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <button type="submit" class="btn btn-shs-primary btn-sm w-100">Simpan Cabang</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-building text-primary me-1"></i> Daftar Cabang</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Cabang</th>
                        <th>Wilayah</th>
                        <th class="text-center">Pegawai</th>
                        <th class="text-center">Petani</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($branches as $branch)
                        <tr>
                            <td><span class="badge badge-shs">{{ $branch->code }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $branch->name }}</div>
                                <small class="text-muted">HCM Keyword: {{ $branch->hcm_unit_keyword ?? '-' }}</small>
                            </td>
                            <td class="small">{{ $branch->region ?? '-' }}</td>
                            <td class="text-center">{{ $branch->users_count }}</td>
                            <td class="text-center fw-bold text-success">{{ $branch->farmers_count }}</td>
                            <td>
                                <span class="badge {{ $branch->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $branch->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
