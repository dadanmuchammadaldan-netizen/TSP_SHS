@extends('layouts.admin')

@section('title', 'Penerimaan CBKS & Timbang')
@section('page_title', 'Penerimaan CBKS, Penimbangan & BASTB')

@section('content')
@php $canReceive = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang', 'staff_cabang', 'qc']); @endphp
<div class="row g-4">
    @if($canReceive)
        <div class="col-lg-4">
            <div class="shs-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-truck text-primary me-1"></i> Catat Penerimaan CBKS</h6>
                <form action="{{ route('deliveries.store') }}" method="POST">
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
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tanggal Terima</label>
                        <input type="date" name="delivery_date" value="{{ now()->toDateString() }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Berat Bruto (Kg)</label>
                            <input type="number" step="0.01" min="1" name="gross_weight_kg" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tara / Karung (Kg)</label>
                            <input type="number" step="0.01" min="0" name="tare_weight_kg" value="0" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Gudang</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-shs-primary btn-sm w-100">Simpan & Terbitkan No. BASTB</button>
                </form>
            </div>
        </div>
    @endif

    <div class="{{ $canReceive ? 'col-lg-8' : 'col-12' }}">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-box-seam text-primary me-1"></i> Riwayat Penerimaan CBKS</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>No. BASTB</th>
                        <th>Petani & Kontrak</th>
                        <th>Tanggal</th>
                        <th>Bruto / Tara / Bersih</th>
                        <th>Status QC</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($deliveries as $d)
                        <tr>
                            <td class="small fw-bold">{{ $d->bastb_no }}</td>
                            <td>
                                <div class="fw-semibold">{{ $d->farmer?->full_name }}</div>
                                <small class="text-muted">{{ $d->contract?->contract_no }} ({{ $d->branch?->code }})</small>
                            </td>
                            <td class="small">{{ $d->delivery_date->format('d M Y') }}</td>
                            <td class="small">
                                <div>Bruto: {{ number_format((float)$d->gross_weight_kg, 2) }} kg</div>
                                <div class="fw-bold text-success">Bersih: {{ number_format((float)$d->net_weight_kg, 2) }} kg</div>
                            </td>
                            <td>
                                @if($d->qcInspection)
                                    <span class="badge {{ $d->qcInspection->qc_result === 'rejected' ? 'bg-danger' : 'bg-success' }}">
                                        {{ strtoupper($d->qcInspection->qc_result) }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu QC</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada penerimaan CBKS.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
