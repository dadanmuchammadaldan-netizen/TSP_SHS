@extends('layouts.admin')

@section('title', 'Detail DP ' . $dpRequest->dp_no)
@section('page_title', 'Detail Pengajuan DP — ' . $dpRequest->dp_no)

@section('content')
<div class="mb-3">
    <a href="{{ route('dp-requests.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="shs-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $dpRequest->farmer?->full_name }}</h5>
                    <div class="text-muted small">{{ $dpRequest->branch?->name }} • Kontrak: {{ $dpRequest->contract?->contract_no }}</div>
                </div>
                <span class="badge bg-primary">{{ $dpRequest->statusLabel() }}</span>
            </div>

            <div class="row g-3 small border-top pt-3">
                <div class="col-md-4">
                    <div class="text-muted">DP Diajukan</div>
                    <div class="fw-bold text-primary">Rp {{ number_format((float)$dpRequest->requested_amount, 0, ',', '.') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">DP Disetujui</div>
                    <div class="fw-bold text-success">
                        {{ $dpRequest->approved_amount ? 'Rp ' . number_format((float)$dpRequest->approved_amount, 0, ',', '.') : '-' }}
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Tanggal Cair ke Petani</div>
                    <div class="fw-bold">{{ $dpRequest->disbursed_at?->format('d M Y') ?? '-' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">No. PL 3 BPSB</div>
                    <div class="fw-semibold">{{ $dpRequest->pl3_bpsb_no ?? '-' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">No. BA Negosiasi</div>
                    <div class="fw-semibold">{{ $dpRequest->ba_negotiation_no ?? '-' }}</div>
                </div>
            </div>
        </div>

        @if($canAct)
            <div class="shs-card p-4 border-primary">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-check2-circle me-1"></i> Proses Persetujuan / Pencairan ({{ $actor->roleLabel() }})</h6>
                <form action="{{ route('dp-requests.action', $dpRequest) }}" method="POST">
                    @csrf
                    @if($dpRequest->approval_status === 'pending_cash_committee')
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Nominal Disetujui Cash Committee (Rp)</label>
                            <input type="number" step="1000" name="approved_amount" value="{{ $dpRequest->requested_amount }}" class="form-control form-control-sm" required>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan / Referensi Bukti Transfer</label>
                        <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Catatan atau nomor referensi transfer..."></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="action" value="approve" class="btn btn-shs-green btn-sm">
                            <i class="bi bi-check-lg"></i> Setujui / Lanjutkan Tahap
                        </button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin menolak pengajuan DP ini?')">
                            <i class="bi bi-x-lg"></i> Tolak
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-1"></i> Riwayat Proses DP</h6>
            <div class="list-group list-group-flush">
                @foreach($dpRequest->logs as $log)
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
