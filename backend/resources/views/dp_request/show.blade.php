@extends('layouts.admin')

@section('title', 'Detail DP ' . $dpRequest->dp_no)
@section('page_title', 'Detail Pengajuan DP — ' . $dpRequest->dp_no)

@section('content')
<div class="mb-3">
    <a href="{{ route('dp-requests.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card card-outline card-shs">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="font-weight-bold mb-0">{{ $dpRequest->farmer?->full_name }}</h5>
                    <small class="text-muted">{{ $dpRequest->branch?->name }} • Kontrak: {{ $dpRequest->contract?->contract_no }}</small>
                </div>
                <span class="badge badge-primary ml-auto p-2">{{ $dpRequest->statusLabel() }}</span>
            </div>
            <div class="card-body">
                <div class="row small">
                    <div class="col-md-4 mb-2">
                        <div class="text-muted">DP Diajukan</div>
                        <div class="font-weight-bold text-primary">Rp {{ number_format((float)$dpRequest->requested_amount, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="text-muted">DP Disetujui</div>
                        <div class="font-weight-bold text-success">
                            {{ $dpRequest->approved_amount ? 'Rp ' . number_format((float)$dpRequest->approved_amount, 0, ',', '.') : '-' }}
                        </div>
                    </div>
                    <div class="col-md-4 mb-2">
                        <div class="text-muted">Tanggal Cair ke Petani</div>
                        <div class="font-weight-bold">{{ $dpRequest->disbursed_at?->format('d M Y') ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">No. PL 3 BPSB</div>
                        <div class="font-weight-bold">{{ $dpRequest->pl3_bpsb_no ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">No. BA Negosiasi</div>
                        <div class="font-weight-bold">{{ $dpRequest->ba_negotiation_no ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($canAct)
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-check-circle text-primary mr-1"></i> Proses Persetujuan ({{ $actor->roleLabel() }})</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('dp-requests.action', $dpRequest) }}" method="POST">
                        @csrf
                        @if($dpRequest->approval_status === 'pending_cash_committee')
                            <div class="form-group">
                                <label class="small font-weight-bold">Nominal Disetujui Cash Committee (Rp)</label>
                                <input type="number" step="1000" name="approved_amount" value="{{ $dpRequest->requested_amount }}" class="form-control form-control-sm" required>
                            </div>
                        @endif
                        <div class="form-group">
                            <label class="small font-weight-bold">Catatan / Referensi Bukti Transfer</label>
                            <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Catatan atau nomor referensi transfer..."></textarea>
                        </div>
                        <button type="submit" name="action" value="approve" class="btn btn-shs-green btn-sm">
                            <i class="fas fa-check mr-1"></i> Setujui / Lanjutkan Tahap
                        </button>
                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin menolak pengajuan DP ini?')">
                            <i class="fas fa-times mr-1"></i> Tolak
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="card card-outline card-shs">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-history text-primary mr-1"></i> Riwayat Proses DP</h3>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($dpRequest->logs as $log)
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span class="font-weight-bold small text-uppercase">{{ $log->action }} ({{ $log->actor_role }})</span>
                                <small class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="small text-primary">{{ $log->from_status }} &rarr; {{ $log->to_status }}</div>
                            @if($log->notes)
                                <div class="small text-muted mt-1">{{ $log->notes }}</div>
                            @endif
                            <div class="small text-secondary">Oleh: {{ $log->actor?->name ?? 'Sistem' }}</div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
