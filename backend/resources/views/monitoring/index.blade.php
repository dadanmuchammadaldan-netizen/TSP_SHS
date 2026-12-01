@extends('layouts.admin')

@section('title', 'Monitoring Tanam')
@section('page_title', 'Pengawalan & Monitoring Tanam (Format Agrofarm)')

@section('content')
@php $canLog = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'staff_cabang']); @endphp
<div class="card card-outline card-shs-green">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold"><i class="fas fa-map-marked-alt text-success mr-1"></i> Riwayat Pengawalan Lapangan</h3>
        @if($canLog)
            <button type="button" class="btn btn-shs-green btn-sm ml-auto" data-toggle="modal" data-target="#modalAddMonitoring">
                <i class="fas fa-plus mr-1"></i> Catat Monitoring
            </button>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kontrak & Petani</th>
                <th>Cabang</th>
                <th>Fase Tanaman</th>
                <th>Kondisi</th>
                <th>Est. Hasil</th>
                <th>Siap Panen?</th>
            </tr>
            </thead>
            <tbody>
            @foreach($monitorings as $m)
                <tr>
                    <td class="small">{{ $m->activity_date->format('d M Y') }}</td>
                    <td>
                        <div class="font-weight-bold small">{{ $m->contract?->contract_no }}</div>
                        <small class="text-muted">{{ $m->contract?->farmer?->full_name }}</small>
                    </td>
                    <td class="small">{{ $m->branch?->name }}</td>
                    <td class="small">{{ $m->crop_stage }}</td>
                    <td><span class="badge badge-info">{{ $m->crop_condition }}</span></td>
                    <td class="font-weight-bold">{{ number_format((float)$m->estimated_yield_ton, 2) }} Ton</td>
                    <td>
                        <span class="badge {{ $m->ready_for_harvest ? 'badge-success' : 'badge-secondary' }}">
                            {{ $m->ready_for_harvest ? 'Siap Panen' : 'Belum' }}
                        </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($canLog)
<div class="modal fade" id="modalAddMonitoring" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('monitorings.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Catat Monitoring Lapangan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Cari & Pilih Kontrak TSP</label>
                    <select name="contract_id" class="form-control select2" required>
                        <option value="">-- Pilih Kontrak --</option>
                        @foreach($contracts as $c)
                            <option value="{{ $c->id }}">{{ $c->contract_no }} — {{ $c->farmer?->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Tanggal Kegiatan</label>
                        <input type="date" name="activity_date" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Estimasi Hasil (Ton)</label>
                        <input type="number" step="0.01" name="estimated_yield_ton" value="50" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Fase Tanaman</label>
                        <select name="crop_stage" class="form-control form-control-sm" required>
                            <option value="Tanam / Vegetatif">Tanam / Vegetatif</option>
                            <option value="Generatif">Generatif</option>
                            <option value="Siap Panen">Siap Panen</option>
                        </select>
                    </div>
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Kondisi Tanaman</label>
                        <select name="crop_condition" class="form-control form-control-sm" required>
                            <option value="Baik">Baik</option>
                            <option value="Perlu Perhatian">Perlu Perhatian</option>
                            <option value="Terkendala">Terkendala</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Latitude</label>
                        <input type="text" name="latitude" class="form-control form-control-sm" placeholder="-6.3512">
                    </div>
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Longitude</label>
                        <input type="text" name="longitude" class="form-control form-control-sm" placeholder="107.6543">
                    </div>
                </div>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="ready_for_harvest" value="1" id="ready_for_harvest">
                    <label class="form-check-label small font-weight-bold text-success" for="ready_for_harvest">Tanaman Siap Panen (Layak Verifikasi DP)</label>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Temuan & Tindak Lanjut</label>
                    <textarea name="findings_and_followup" rows="2" class="form-control form-control-sm"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-green">Simpan Log Lapangan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
