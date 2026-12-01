@extends('layouts.admin')

@section('title', 'Detail Pelunasan ' . $settlement->settlement_no)
@section('page_title', 'Detail Pelunasan — ' . $settlement->settlement_no)

@section('content')
<div class="mb-3">
    <a href="{{ route('settlements.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="shs-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $settlement->farmer?->full_name }}</h5>
                    <div class="text-muted small">{{ $settlement->branch?->name }} • Kontrak: {{ $settlement->contract?->contract_no }}</div>
                </div>
                <span class="badge bg-primary">{{ $settlement->statusLabel() }}</span>
            </div>

            <table class="table table-sm small mb-0">
                <tr>
                    <td class="text-muted">Total CBKS Diterima (QC)</td>
                    <td class="text-end fw-semibold">{{ number_format((float)$settlement->total_accepted_kg, 2) }} kg</td>
                </tr>
                <tr>
                    <td class="text-muted">Nilai Bruto CBKS (CBKS &times; Harga Rafaksi)</td>
                    <td class="text-end fw-semibold">Rp {{ number_format((float)$settlement->gross_cbks_value, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Potongan Harga Benih Sumber</td>
                    <td class="text-end text-danger">- Rp {{ number_format((float)$settlement->seed_debt_deduction, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Potongan Uang Muka (DP) Diterima</td>
                    <td class="text-end text-danger">- Rp {{ number_format((float)$settlement->dp_deduction, 0, ',', '.') }}</td>
                </tr>
                <tr class="table-light">
                    <td class="fw-bold">Nilai Bersih Pelunasan</td>
                    <td class="text-end fw-bold fs-6 text-success">Rp {{ number_format((float)$settlement->net_settlement_amount, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        @if($canAct)
            <div class="shs-card p-4 border-primary">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-check2-circle me-1"></i> Proses Pelunasan ({{ $actor->roleLabel() }})</h6>
                <form action="{{ route('settlements.action', $settlement) }}" method="POST">
                    @csrf
                    @if($settlement->status === 'approved')
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Evaluasi Kinerja Petani (1–5 Bintang)</label>
                            <select name="performance_rating" class="form-select form-select-sm" required>
                                <option value="5">5 — Sangat Baik (Direkomendasikan Lanjut)</option>
                                <option value="4">4 — Baik</option>
                                <option value="3">3 — Cukup</option>
                                <option value="2">2 — Kurang (Perlu Pembinaan)</option>
                                <option value="1">1 — Buruk (Pertimbangkan Blacklist)</option>
                            </select>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan / Referensi Bukti Transfer</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="approve" class="btn btn-shs-green btn-sm">
                            <i class="bi bi-check-lg"></i> Setujui / Selesaikan Pembayaran
                        </button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin menolak pelunasan ini?')">
                            <i class="bi bi-x-lg"></i> Tolak
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-1"></i> Riwayat Pelunasan</h6>
            <div class="list-group list-group-flush">
                @foreach($settlement->logs as $log)
                    <div class="list-group-item px-0">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold small text-uppercase">{{ $log->action }} ({{ $log->actor_role }})</span>
                            <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                        </div>
                        <div class="small text-primary">{{ $log->from_status }} &rarr; {{ $log->to_status }}</div>
                        @if($log->notes)
                            <div class="small text-muted mt-1">{{ $log->notes }}</div>
                        @endif
                        <div class="small text-secondary">Oleh: {{ $log->actor?->name ?? 'Sistem' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
