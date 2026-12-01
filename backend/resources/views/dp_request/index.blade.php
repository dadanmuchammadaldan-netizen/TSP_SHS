@extends('layouts.admin')

@section('title', 'Pengajuan Uang Muka (DP)')
@section('page_title', 'Pengajuan & Pencairan Uang Muka (DP) TSP')

@section('content')
@php $canRequest = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang']); @endphp
<div class="row g-4">
    @if($canRequest)
        <div class="col-lg-4">
            <div class="shs-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-cash-stack text-primary me-1"></i> Ajukan Uang Muka (DP)</h6>
                <form action="{{ route('dp-requests.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kontrak TSP Aktif</label>
                        <select name="contract_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kontrak --</option>
                            @foreach($contracts as $c)
                                <option value="{{ $c->id }}">
                                    {{ $c->contract_no }} — {{ $c->farmer?->full_name }} (Maks Rp {{ number_format((float)$c->max_dp_amount, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nominal DP Diajukan (Rp)</label>
                        <input type="number" step="1000" min="1" name="requested_amount" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">No. Hasil PL 3 BPSB</label>
                        <input type="text" name="pl3_bpsb_no" class="form-control form-control-sm" placeholder="Nomor dokumen PL 3 BPSB">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">No. BA Negosiasi / Survey Harga</label>
                        <input type="text" name="ba_negotiation_no" class="form-control form-control-sm" placeholder="Nomor BA Negosiasi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Pengajuan</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-shs-primary btn-sm w-100">Ajukan DP ke Divisi NO</button>
                </form>
            </div>
        </div>
    @endif

    <div class="{{ $canRequest ? 'col-lg-8' : 'col-12' }}">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-list-ul text-primary me-1"></i> Daftar Pengajuan Uang Muka (DP)</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>No. DP</th>
                        <th>Petani & Kontrak</th>
                        <th>Nominal Diajukan</th>
                        <th>Status Persetujuan</th>
                        <th class="text-end">Detail</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($dpRequests as $dp)
                        <tr>
                            <td class="small fw-bold">{{ $dp->dp_no }}</td>
                            <td>
                                <div class="fw-semibold">{{ $dp->farmer?->full_name }}</div>
                                <small class="text-muted">{{ $dp->contract?->contract_no }} ({{ $dp->branch?->code }})</small>
                            </td>
                            <td class="fw-semibold text-primary">Rp {{ number_format((float)$dp->requested_amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $dp->approval_status === 'rejected' ? 'bg-danger' : ($dp->approval_status === 'paid_to_farmer' ? 'bg-success' : 'bg-warning text-dark') }}">
                                    {{ $dp->statusLabel() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('dp-requests.show', $dp) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada pengajuan Uang Muka (DP).</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
