@extends('layouts.admin')

@section('title', 'Dashboard TSP')
@section('page_title', 'Dashboard Program TSP')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box" style="background-color:#0A3D7A; color:#fff;">
            <div class="inner">
                <h3>{{ $stats['total_branches'] }}</h3>
                <p>Cabang Aktif</p>
            </div>
            <div class="icon"><i class="fas fa-building"></i></div>
            <a href="{{ route('branches.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['total_mapped_users'] }}</h3>
                <p>Pegawai Ter-mapping</p>
            </div>
            <div class="icon"><i class="fas fa-user-shield"></i></div>
            <a href="{{ route('users.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box" style="background-color:#2E8B57; color:#fff;">
            <div class="inner">
                <h3>{{ $stats['total_farmers'] }}</h3>
                <p>Total Petani TSP</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('farmers.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['active_farmers'] }}</h3>
                <p>Petani Status Aktif</p>
            </div>
            <div class="icon"><i class="fas fa-seedling"></i></div>
            <a href="{{ route('farmers.index') }}" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card card-outline card-shs">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-building text-primary mr-1"></i> Sebaran Petani per Cabang</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Cabang</th>
                        <th>Wilayah</th>
                        <th class="text-right">Jumlah Petani</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($branches as $branch)
                        <tr>
                            <td><span class="badge badge-primary">{{ $branch->code }}</span></td>
                            <td class="font-weight-bold">{{ $branch->name }}</td>
                            <td class="small text-muted">{{ $branch->region ?? '-' }}</td>
                            <td class="text-right font-weight-bold">{{ $branch->farmers_count }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-outline card-shs-green">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-users text-success mr-1"></i> Petani Terbaru Terdaftar</h3>
                <div class="card-tools">
                    <a href="{{ route('farmers.index') }}" class="btn btn-tool btn-sm"><i class="fas fa-list"></i> Semua</a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead>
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
                            <td class="small font-weight-bold">{{ $farmer->farmer_code }}</td>
                            <td>{{ $farmer->full_name }}</td>
                            <td class="small text-muted">{{ $farmer->branch?->name }}</td>
                            <td><span class="badge badge-success text-uppercase">{{ $farmer->supplier_category }}</span></td>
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
