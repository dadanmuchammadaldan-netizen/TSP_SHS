@extends('layouts.admin')

@section('title', 'Uji QC & Rafaksi')
@section('page_title', 'Pemeriksaan Kualitas (QC) & Penetapan Harga Rafaksi')

@section('content')
@php $canQc = in_array($actor->role_tsp, ['superadmin', 'qc', 'admin_cabang', 'kepala_cabang']); @endphp
<div class="row g-4">
    @if($canQc)
        <div class="col-lg-4">
            <div class="shs-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-clipboard2-check text-success me-1"></i> Input Hasil Uji QC</h6>
                <form action="{{ route('qc-inspections.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Lot Penerimaan (Belum QC)</label>
                        <select name="delivery_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih No. BASTB --</option>
                            @foreach($pendingDeliveries as $pd)
                                <option value="{{ $pd->id }}">
                                    {{ $pd->bastb_no }} — {{ $pd->farmer?->full_name }} ({{ number_format((float)$pd->net_weight_kg, 0) }} kg)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Kadar Air (%)</label>
                            <input type="number" step="0.01" name="moisture_pct" class="form-control form-control-sm" value="14.0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Kemurnian (%)</label>
                            <input type="number" step="0.01" name="purity_pct" class="form-control form-control-sm" value="98.0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Daya Tumbuh (%)</label>
                            <input type="number" step="0.01" name="germination_pct" class="form-control form-control-sm" value="85.0">
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Berat Diterima (Kg)</label>
                            <input type="number" step="0.01" min="0" name="accepted_weight_kg" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Harga Rafaksi (Rp/kg)</label>
                            <input type="number" step="1" min="0" name="rafaksi_price_per_kg" class="form-control form-control-sm" value="6500" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Keputusan QC</label>
                        <select name="qc_result" class="form-select form-select-sm" required>
                            <option value="passed">Passed (Sesuai Standar)</option>
                            <option value="rafaksi">Rafaksi (Diterima dengan Penyesuaian)</option>
                            <option value="rejected">Rejected (Ditolak)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan QC</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-shs-green btn-sm w-100">Simpan Hasil QC</button>
                </form>
            </div>
        </div>
    @endif

    <div class="{{ $canQc ? 'col-lg-8' : 'col-12' }}">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-journal-text text-primary me-1"></i> Riwayat Hasil Uji QC</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>BASTB & Petani</th>
                        <th>Parameter Mutu</th>
                        <th>Diterima & Harga Rafaksi</th>
                        <th>Hasil</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($inspections as $qc)
                        <tr>
                            <td>
                                <div class="fw-bold small">{{ $qc->delivery?->bastb_no }}</div>
                                <small class="text-muted">{{ $qc->delivery?->farmer?->full_name }}</small>
                            </td>
                            <td class="small">
                                KA: {{ $qc->moisture_pct }}% • Murni: {{ $qc->purity_pct }}%
                                @if($qc->germination_pct) • DT: {{ $qc->germination_pct }}% @endif
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ number_format((float)$qc->accepted_weight_kg, 2) }} kg</div>
                                <div class="text-primary">Rp {{ number_format((float)$qc->rafaksi_price_per_kg, 0, ',', '.') }}/kg</div>
                            </td>
                            <td>
                                <span class="badge {{ $qc->qc_result === 'rejected' ? 'bg-danger' : ($qc->qc_result === 'rafaksi' ? 'bg-warning text-dark' : 'bg-success') }}">
                                    {{ strtoupper($qc->qc_result) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Belum ada hasil uji QC.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
