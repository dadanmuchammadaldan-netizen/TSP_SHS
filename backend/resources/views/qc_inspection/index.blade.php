@extends('layouts.admin')

@section('title', 'Uji QC & Rafaksi')
@section('page_title', 'Pemeriksaan Kualitas (QC) & Penetapan Harga Rafaksi')

@section('content')
@php $canQc = in_array($actor->role_tsp, ['superadmin', 'qc', 'admin_cabang', 'kepala_cabang']); @endphp
<div class="card card-outline card-shs-green">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold"><i class="fas fa-clipboard-check text-success mr-1"></i> Riwayat Hasil Uji QC</h3>
        @if($canQc)
            <button type="button" class="btn btn-shs-green btn-sm ml-auto" data-toggle="modal" data-target="#modalAddQc">
                <i class="fas fa-plus mr-1"></i> Input Hasil QC
            </button>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>No. BASTB</th>
                <th>Petani</th>
                <th>Kadar Air / Murni / DT</th>
                <th>Berat Diterima</th>
                <th>Harga Rafaksi</th>
                <th>Hasil QC</th>
            </tr>
            </thead>
            <tbody>
            @foreach($inspections as $qc)
                <tr>
                    <td class="small font-weight-bold">{{ $qc->delivery?->bastb_no }}</td>
                    <td class="font-weight-bold">{{ $qc->delivery?->farmer?->full_name }}</td>
                    <td class="small">
                        KA: {{ $qc->moisture_pct }}% • Murni: {{ $qc->purity_pct }}%
                        @if($qc->germination_pct) • DT: {{ $qc->germination_pct }}% @endif
                    </td>
                    <td class="font-weight-bold">{{ number_format((float)$qc->accepted_weight_kg, 2) }} kg</td>
                    <td class="text-primary font-weight-bold">Rp {{ number_format((float)$qc->rafaksi_price_per_kg, 0, ',', '.') }}/kg</td>
                    <td>
                        <span class="badge {{ $qc->qc_result === 'rejected' ? 'badge-danger' : ($qc->qc_result === 'rafaksi' ? 'badge-warning' : 'badge-success') }}">
                            {{ strtoupper($qc->qc_result) }}
                        </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($canQc)
<div class="modal fade" id="modalAddQc" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('qc-inspections.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Input Hasil Uji QC</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Cari & Pilih Lot BASTB (Belum QC)</label>
                    <select name="delivery_id" class="form-control select2" required>
                        <option value="">-- Pilih No. BASTB --</option>
                        @foreach($pendingDeliveries as $pd)
                            <option value="{{ $pd->id }}">
                                {{ $pd->bastb_no }} — {{ $pd->farmer?->full_name }} ({{ number_format((float)$pd->net_weight_kg, 0) }} kg)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group col-4">
                        <label class="small font-weight-bold">Kadar Air (%)</label>
                        <input type="number" step="0.01" name="moisture_pct" class="form-control form-control-sm" value="14.0" required>
                    </div>
                    <div class="form-group col-4">
                        <label class="small font-weight-bold">Kemurnian (%)</label>
                        <input type="number" step="0.01" name="purity_pct" class="form-control form-control-sm" value="98.0" required>
                    </div>
                    <div class="form-group col-4">
                        <label class="small font-weight-bold">Daya Tumbuh (%)</label>
                        <input type="number" step="0.01" name="germination_pct" class="form-control form-control-sm" value="85.0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Berat Diterima (Kg)</label>
                        <input type="number" step="0.01" min="0" name="accepted_weight_kg" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Harga Rafaksi (Rp/kg)</label>
                        <input type="number" step="1" min="0" name="rafaksi_price_per_kg" class="form-control form-control-sm" value="6500" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Keputusan QC</label>
                    <select name="qc_result" class="form-control form-control-sm" required>
                        <option value="passed">Passed (Sesuai Standar)</option>
                        <option value="rafaksi">Rafaksi (Diterima dengan Penyesuaian)</option>
                        <option value="rejected">Rejected (Ditolak)</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Catatan QC</label>
                    <textarea name="notes" rows="2" class="form-control form-control-sm"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-green">Simpan Hasil QC</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
