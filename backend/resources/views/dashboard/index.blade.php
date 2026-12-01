@extends('layouts.admin')

@section('title', 'Dashboard TSP')
@section('page_title', 'Dashboard Program TSP')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="shs-card p-3">
            <div class="text-muted small">Cabang Aktif</div>
            <div class="fs-3 fw-bold text-primary">{{ $stats['total_branches'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="shs-card p-3">
            <div class="text-muted small">Pegawai Ter-mapping</div>
            <div class="fs-3 fw-bold text-dark">{{ $stats['total_mapped_users'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="shs-card p-3">
            <div class="text-muted small">Total Petani TSP</div>
            <div class="fs-3 fw-bold text-success">{{ $stats['total_farmers'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="shs-card p-3">
            <div class="text-muted small">Petani Status Aktif</div>
            <div class="fs-3 fw-bold text-warning">{{ $stats['active_farmers'] }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-building text-primary me-1"></i> Sebaran Petani per Cabang</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Cabang</th>
                        <th>Wilayah</th>
                        <th class="text-end">Jumlah Petani</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($branches as $branch)
                        <tr>
                            <td><span class="badge badge-shs">{{ $branch->code }}</span></td>
                            <td class="fw-semibold">{{ $branch->name }}</td>
                            <td class="text-muted small">{{ $branch->region ?? '-' }}</td>
                            <td class="text-end fw-bold">{{ $branch->farmers_count }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="shs-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-people text-success me-1"></i> Petani Terbaru Terdaftar</h6>
                <a href="{{ route('farmers.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Petani</th>
                        <th>Cabang</th>
                        <th>Kategori</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($recentFarmers as $farmer)
                        <tr>
                            <td class="small fw-semibold">{{ $farmer->farmer_code }}</td>
                            <td>{{ $farmer->full_name }}</td>
                            <td class="small text-muted">{{ $farmer->branch?->name }}</td>
                            <td><span class="badge bg-success-subtle text-success text-uppercase">{{ $farmer->supplier_category }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Belum ada petani terdaftar.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
