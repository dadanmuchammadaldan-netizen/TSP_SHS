@extends('layouts.admin')

@section('title', 'Pengajuan Uang Muka (DP)')
@section('page_title', 'Pengajuan & Pencairan Uang Muka (DP) TSP')

@section('content')
@php $canRequest = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang']); @endphp
<div class="card card-outline card-shs">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title font-weight-bold">
            <i class="fas fa-money-bill-wave mr-1"></i>
            {{ $pendingOnly ? 'Daftar Pengajuan DP Menunggu Persetujuan Anda' : 'Daftar Pengajuan Uang Muka (DP)' }}
        </h3>
        @if($canRequest)
            <button type="button" class="btn btn-shs-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalAddDp">
                <i class="fas fa-plus mr-1"></i> Ajukan DP
            </button>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>No. DP</th>
                <th>Petani</th>
                <th>Kontrak & Cabang</th>
                <th>Nominal Diajukan</th>
                <th>Status Persetujuan</th>
                <th class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($dpRequests as $dp)
                <tr>
                    <td class="small font-weight-bold">{{ $dp->dp_no }}</td>
                    <td class="font-weight-bold">{{ $dp->farmer?->full_name }}</td>
                    <td class="small">{{ $dp->contract?->contract_no }} ({{ $dp->branch?->code }})</td>
                    <td class="font-weight-bold text-primary">Rp {{ number_format((float)$dp->requested_amount, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $dp->approval_status === 'rejected' ? 'badge-danger' : ($dp->approval_status === 'paid_to_farmer' ? 'badge-success' : 'badge-warning') }}">
                            {{ $dp->statusLabel() }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('dp-requests.show', $dp) }}" class="btn btn-xs btn-outline-primary">
                            <i class="fas fa-eye"></i> Proses
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($canRequest)
<div class="modal fade" id="modalAddDp" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('dp-requests.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Ajukan Uang Muka (DP)</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Cari & Pilih Kontrak TSP</label>
                    <select name="contract_id" class="form-control select2" required>
                        <option value="">-- Pilih Kontrak --</option>
                        @foreach($contracts as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->contract_no }} — {{ $c->farmer?->full_name }} (Maks Rp {{ number_format((float)$c->max_dp_amount, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Nominal DP Diajukan (Rp)</label>
                    <input type="number" step="1000" min="1" name="requested_amount" class="form-control form-control-sm" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">No. Hasil PL 3 BPSB</label>
                    <input type="text" name="pl3_bpsb_no" class="form-control form-control-sm" placeholder="Nomor dokumen PL 3 BPSB">
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">No. BA Negosiasi / Survey Harga</label>
                    <input type="text" name="ba_negotiation_no" class="form-control form-control-sm" placeholder="Nomor BA Negosiasi">
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Catatan Pengajuan</label>
                    <textarea name="notes" rows="2" class="form-control form-control-sm"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-primary">Ajukan DP ke Divisi NO</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
