@extends('layouts.admin')

@section('title', $pendingOnly ? 'Pengajuan Menunggu Persetujuan' : 'Status Pengajuan TSP')
@section('page_title', $pendingOnly ? 'Pengajuan TSP — Menunggu Persetujuan Anda' : 'Status Pengajuan TSP')

@section('content')
@php $canSubmit = auth()->user()->hasPermission('applications', 'create'); @endphp
<div class="card card-outline card-shs">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-file-signature mr-1"></i>
            {{ $pendingOnly ? 'Daftar Pengajuan Menunggu Persetujuan Anda' : 'Daftar Status Pengajuan TSP' }}
        </h3>
        <div class="ml-auto d-flex align-items-center">
            @if(! $pendingOnly)
                <form action="{{ route('applications.index') }}" method="GET" class="mr-2">
                    <select name="stage" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Tahapan</option>
                        @foreach($stages as $key => $label)
                            <option value="{{ $key }}" {{ $stageFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            @endif
            @if($canSubmit)
                <a href="{{ route('applications.create') }}" class="btn btn-shs-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Buat Pengajuan Baru
                </a>
            @endif
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>No. Pengajuan</th>
                <th>Petani</th>
                <th>Cabang</th>
                <th>Luas & Tier</th>
                <th>Varietas</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($applications as $app)
                <tr>
                    <td class="small font-weight-bold">{{ $app->application_no }}</td>
                    <td class="font-weight-bold">{{ $app->farmer?->full_name }}</td>
                    <td class="small">{{ $app->branch?->name }}</td>
                    <td class="small">
                        {{ number_format((float)$app->proposed_area_ha, 2) }} Ha
                        <span class="badge badge-primary text-uppercase">{{ $app->proposed_tier }}</span>
                    </td>
                    <td class="small">{{ $app->variety }}</td>
                    <td>
                        <span class="badge {{ $app->stage_status === 'rejected' ? 'badge-danger' : ($app->stage_status === 'contracted' ? 'badge-success' : 'badge-info') }}">
                            {{ $app->stageLabel() }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('applications.show', $app) }}" class="btn btn-xs btn-outline-primary">
                            <i class="fas fa-eye"></i> Proses
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
