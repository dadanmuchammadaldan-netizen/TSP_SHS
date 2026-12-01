@extends('layouts.admin')

@section('title', 'Rekonsiliasi & Pelunasan')
@section('page_title', 'Rekonsiliasi & Pembayaran Pelunasan (One Day Payment)')

@section('content')
@php $canCreate = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'keuangan']); @endphp
<div class="row g-4">
    @if($canCreate)
        <div class="col-lg-4">
            <div class="shs-card p-4">
                <h6 class="fw-bold mb-2"><i class="bi bi-calculator text-primary me-1"></i> Hitung & Ajukan Pelunasan</h6>
                <p class="text-muted small mb-3">
                    Rumus otomatis: <code>(CBKS Diterima &times; Harga Rafaksi) - Benih Sumber - DP</code>
                </p>
                <form action="{{ route('settlements.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kontrak TSP Aktif</label>
                        <select name="contract_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kontrak --</option>
                            @foreach($contracts as $c)
                                <option value="{{ $c->id }}">{{ $c->contract_no }} — {{ $c->farmer?->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Rekonsiliasi</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Lampiran BAP, BASTB, Faktur..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-shs-primary btn-sm w-100">Hitung Otomatis & Ajukan ke NO</button>
                </form>
            </div>
        </div>
    @endif

    <div class="{{ $canCreate ? 'col-lg-8' : 'col-12' }}">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-receipt text-primary me-1"></i> Daftar Pelunasan Mitra TSP</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>No. Pelunasan</th>
                        <th>Petani & Kontrak</th>
                        <th>Nilai Bersih Pelunasan</th>
                        <th>Status</th>
                        <th class="text-end">Detail</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($settlements as $s)
                        <tr>
                            <td class="small fw-bold">{{ $s->settlement_no }}</td>
                            <td>
                                <div class="fw-semibold">{{ $s->farmer?->full_name }}</div>
                                <small class="text-muted">{{ $s->contract?->contract_no }} ({{ $s->branch?->code }})</small>
                            </td>
                            <td class="fw-bold text-success">Rp {{ number_format((float)$s->net_settlement_amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $s->status === 'paid' ? 'bg-success' : ($s->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ $s->statusLabel() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('settlements.show', $s) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada pengajuan pelunasan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
