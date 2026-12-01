@extends('layouts.admin')

@section('title', 'Rekonsiliasi & Pelunasan')
@section('page_title', 'Rekonsiliasi & Pembayaran Pelunasan (One Day Payment)')

@section('content')
@php $canCreate = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'keuangan']); @endphp
<div class="card card-outline card-shs">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-receipt mr-1"></i>
            {{ $pendingOnly ? 'Daftar Pelunasan Menunggu Persetujuan Anda' : 'Daftar Pelunasan Mitra TSP' }}
        </h3>
        @if($canCreate)
            <button type="button" class="btn btn-shs-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalAddSettlement">
                <i class="fas fa-calculator mr-1"></i> Hitung & Ajukan Pelunasan
            </button>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>No. Pelunasan</th>
                <th>Petani</th>
                <th>Kontrak & Cabang</th>
                <th>Nilai Bruto</th>
                <th>Potongan DP & Benih</th>
                <th>Nilai Bersih Pelunasan</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($settlements as $s)
                <tr>
                    <td class="small font-weight-bold">{{ $s->settlement_no }}</td>
                    <td class="font-weight-bold">{{ $s->farmer?->full_name }}</td>
                    <td class="small">{{ $s->contract?->contract_no }} ({{ $s->branch?->code }})</td>
                    <td class="small">Rp {{ number_format((float)$s->gross_cbks_value, 0, ',', '.') }}</td>
                    <td class="small text-danger">- Rp {{ number_format((float)$s->dp_deduction + (float)$s->seed_debt_deduction, 0, ',', '.') }}</td>
                    <td class="font-weight-bold text-success">Rp {{ number_format((float)$s->net_settlement_amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $s->status === 'paid' ? 'badge-success' : ($s->status === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                            {{ $s->statusLabel() }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('settlements.show', $s) }}" class="btn btn-xs btn-outline-primary">
                            <i class="fas fa-eye"></i> Proses
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($canCreate)
<div class="modal fade" id="modalAddSettlement" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('settlements.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Hitung & Ajukan Pelunasan</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">
                    Rumus otomatis: <code>(CBKS Diterima &times; Harga Rafaksi) - Benih Sumber - DP</code>
                </p>
                <div class="form-group">
                    <label class="small font-weight-bold">Cari & Pilih Kontrak TSP</label>
                    <select name="contract_id" class="form-control select2" required>
                        <option value="">-- Pilih Kontrak --</option>
                        @foreach($contracts as $c)
                            <option value="{{ $c->id }}">{{ $c->contract_no }} — {{ $c->farmer?->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Catatan Rekonsiliasi</label>
                    <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Lampiran BAP, BASTB, Faktur..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-primary">Hitung Otomatis & Ajukan ke NO</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
