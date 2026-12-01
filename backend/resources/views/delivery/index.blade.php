@extends('layouts.admin')

@section('title', 'Penerimaan CBKS & Timbang')
@section('page_title', 'Penerimaan CBKS, Penimbangan & BASTB')

@section('content')
@php $canReceive = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'staff_cabang', 'qc']); @endphp
<div class="card card-outline card-shs">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold"><i class="fas fa-truck text-primary mr-1"></i> Riwayat Penerimaan CBKS</h3>
        @if($canReceive)
            <button type="button" class="btn btn-shs-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalAddDelivery">
                <i class="fas fa-plus mr-1"></i> Catat Penerimaan CBKS
            </button>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>No. BASTB</th>
                <th>Petani</th>
                <th>Kontrak & Cabang</th>
                <th>Tanggal</th>
                <th>Bruto (Kg)</th>
                <th>Berat Bersih (Kg)</th>
                <th>Status QC</th>
            </tr>
            </thead>
            <tbody>
            @foreach($deliveries as $d)
                <tr>
                    <td class="small font-weight-bold">{{ $d->bastb_no }}</td>
                    <td class="font-weight-bold">{{ $d->farmer?->full_name }}</td>
                    <td class="small">{{ $d->contract?->contract_no }} ({{ $d->branch?->code }})</td>
                    <td class="small">{{ $d->delivery_date->format('d M Y') }}</td>
                    <td>{{ number_format((float)$d->gross_weight_kg, 2) }} kg</td>
                    <td class="font-weight-bold text-success">{{ number_format((float)$d->net_weight_kg, 2) }} kg</td>
                    <td>
                        @if($d->qcInspection)
                            <span class="badge {{ $d->qcInspection->qc_result === 'rejected' ? 'badge-danger' : 'badge-success' }}">
                                {{ strtoupper($d->qcInspection->qc_result) }}
                            </span>
                        @else
                            <span class="badge badge-warning">Menunggu QC</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($canReceive)
<div class="modal fade" id="modalAddDelivery" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('deliveries.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Catat Penerimaan CBKS & Terbitkan BASTB</h5>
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
                <div class="form-group">
                    <label class="small font-weight-bold">Tanggal Terima</label>
                    <input type="date" name="delivery_date" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Berat Bruto (Kg)</label>
                        <input type="number" step="0.01" min="1" name="gross_weight_kg" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">Tara / Karung (Kg)</label>
                        <input type="number" step="0.01" min="0" name="tare_weight_kg" value="0" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Catatan Gudang</label>
                    <textarea name="notes" rows="2" class="form-control form-control-sm"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-primary">Simpan & Terbitkan BASTB</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
