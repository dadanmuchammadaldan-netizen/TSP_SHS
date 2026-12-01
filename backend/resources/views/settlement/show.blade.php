@extends('layouts.admin')

@section('title', 'Detail Pelunasan ' . $settlement->settlement_no)
@section('page_title', 'Detail Pelunasan — ' . $settlement->settlement_no)

@section('content')
<div class="mb-3">
    <a href="{{ route('settlements.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar
    </a>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-outline card-shs">
            <!-- Header Utama -->
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="font-weight-bold mb-0">{{ $settlement->farmer?->full_name }}</h5>
                    <small>{{ $settlement->branch?->name }} • Kontrak: {{ $settlement->contract?->contract_no }}</small>
                </div>
                <span class="badge badge-warning ml-auto p-2">{{ $settlement->statusLabel() }}</span>
            </div>

            <div class="card-body p-0">
                <!-- Rekening Tujuan -->
                <div class="px-3 py-2 border-bottom" style="background-color: #f8fafc;">
                    <strong><i class="fas fa-university text-secondary mr-1"></i> Rekening Tujuan Transfer Petani:</strong>
                    {{ $settlement->farmer?->bank_name ?? '-' }} —
                    <span class="font-weight-bold rounded px-2 py-1 mx-1" style="background-color: #e2e8f0; color: #1e293b; border: 1px solid #cbd5e1; letter-spacing: 0.04em;">{{ $settlement->farmer?->bank_account_number ?? '-' }}</span>
                    (a.n. <strong>{{ $settlement->farmer?->bank_account_name ?? $settlement->farmer?->full_name }}</strong>)
                </div>

                <!-- Ringkasan Rekonsiliasi -->
                <table class="table table-sm mb-0">
                    <tr>
                        <td class="text-muted pl-3">Total CBKS Diterima (QC)</td>
                        <td class="text-right font-weight-bold pr-3">{{ number_format((float)$settlement->total_accepted_kg, 2) }} kg</td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Nilai Bruto CBKS (CBKS &times; Harga Rafaksi)</td>
                        <td class="text-right font-weight-bold pr-3">Rp {{ number_format((float)$settlement->gross_cbks_value, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Potongan Harga Benih Sumber</td>
                        <td class="text-right text-danger pr-3">- Rp {{ number_format((float)$settlement->seed_debt_deduction, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted pl-3">Potongan Uang Muka (DP) Diterima</td>
                        <td class="text-right text-danger pr-3">- Rp {{ number_format((float)$settlement->dp_deduction, 0, ',', '.') }}</td>
                    </tr>
                    <tr style="background-color: #f8fafc;">
                        <td class="font-weight-bold pl-3">Nilai Bersih Pelunasan</td>
                        <td class="text-right font-weight-bold text-success pr-3">Rp {{ number_format((float)$settlement->net_settlement_amount, 0, ',', '.') }}</td>
                    </tr>
                </table>

                <!-- Section: Rincian Lot BASTB & Hasil QC -->
                <div class="px-3 py-2 border-top border-bottom font-weight-bold" style="background-color: #f1f5f9; color: #1e293b;">
                    <i class="fas fa-clipboard-check text-secondary mr-1"></i> Rincian Lot Penerimaan (BASTB) &amp; Hasil QC
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0 small">
                        <thead class="thead-light">
                        <tr>
                            <th class="pl-3">No. BASTB</th>
                            <th>Tanggal</th>
                            <th class="text-right">Diterima QC</th>
                            <th class="text-right">Harga Rafaksi</th>
                            <th class="text-right pr-3">Subtotal</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($settlement->contract?->deliveries ?? [] as $del)
                            @php
                                $qc = $del->qcInspection;
                                $sub = $qc && in_array($qc->qc_result, ['passed', 'rafaksi'], true)
                                    ? (float)$qc->accepted_weight_kg * (float)$qc->rafaksi_price_per_kg
                                    : 0;
                            @endphp
                            <tr>
                                <td class="font-weight-bold pl-3">{{ $del->bastb_no }}</td>
                                <td>{{ $del->delivery_date->format('d M Y') }}</td>
                                <td class="text-right">{{ $qc ? number_format((float)$qc->accepted_weight_kg, 0) . ' kg' : '-' }}</td>
                                <td class="text-right">{{ $qc ? 'Rp ' . number_format((float)$qc->rafaksi_price_per_kg, 0, ',', '.') : '-' }}</td>
                                <td class="text-right font-weight-bold pr-3">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-2">Tidak ada lot penerimaan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Section: Rincian Potongan DP -->
                <div class="px-3 py-2 border-top border-bottom font-weight-bold" style="background-color: #f1f5f9; color: #1e293b;">
                    <i class="fas fa-money-bill-wave text-secondary mr-1"></i> Rincian Uang Muka (DP) Terkait Kontrak
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0 small">
                        <thead class="thead-light">
                        <tr>
                            <th class="pl-3">No. DP</th>
                            <th>Tanggal Cair</th>
                            <th>Status</th>
                            <th class="text-right pr-3">Nominal</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($settlement->contract?->dpRequests ?? [] as $dp)
                            <tr>
                                <td class="font-weight-bold pl-3">{{ $dp->dp_no }}</td>
                                <td>{{ $dp->disbursed_at?->format('d M Y') ?? '-' }}</td>
                                <td><span class="badge badge-info">{{ $dp->statusLabel() }}</span></td>
                                <td class="text-right font-weight-bold pr-3">Rp {{ number_format((float)($dp->approved_amount ?? $dp->requested_amount), 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-2">Tidak ada pengajuan DP pada kontrak ini.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($canAct)
                    <!-- Section: Proses Pelunasan -->
                    <div class="px-3 py-2 border-top border-bottom font-weight-bold" style="background-color: #f1f5f9; color: #1e293b;">
                        <i class="fas fa-check-circle text-secondary mr-1"></i> Proses Pelunasan ({{ $actor->roleLabel() }})
                    </div>
                    <div class="p-3">
                        <form action="{{ route('settlements.action', $settlement) }}" method="POST">
                            @csrf
                            @if($settlement->status === 'approved')
                                <div class="form-group">
                                    <label class="small font-weight-bold">Evaluasi Kinerja Petani (1–5 Bintang)</label>
                                    <select name="performance_rating" class="form-control form-control-sm" required>
                                        <option value="5">5 — Sangat Baik (Direkomendasikan Lanjut)</option>
                                        <option value="4">4 — Baik</option>
                                        <option value="3">3 — Cukup</option>
                                        <option value="2">2 — Kurang (Perlu Pembinaan)</option>
                                        <option value="1">1 — Buruk (Pertimbangkan Blacklist)</option>
                                    </select>
                                </div>
                            @endif
                            <div class="form-group">
                                <label class="small font-weight-bold">Catatan / Referensi Bukti Transfer</label>
                                <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Nomor referensi transfer / catatan verifikasi..."></textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" name="action" value="approve" class="btn btn-shs-green btn-sm mr-2">
                                    <i class="fas fa-check mr-1"></i> Setujui / Selesaikan Pembayaran
                                </button>
                                <button type="submit" name="action" value="reject" class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Yakin menolak pelunasan ini?')">
                                    <i class="fas fa-times mr-1"></i> Tolak
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                @if($settlement->status === 'paid' && $settlement->performance_rating)
                    <!-- Section: Evaluasi Kinerja Mitra -->
                    <div class="px-3 py-2 border-top border-bottom font-weight-bold" style="background-color: #f1f5f9; color: #1e293b;">
                        <i class="fas fa-star text-secondary mr-1"></i> Evaluasi Kinerja Mitra
                    </div>
                    <div class="p-3 small">
                        <div class="mb-1"><strong>Rating:</strong> {{ $settlement->performance_rating }} / 5 Bintang</div>
                        <div><strong>Tanggal Lunas:</strong> {{ $settlement->paid_at?->format('d M Y') ?? '-' }}</div>
                        @if($settlement->evaluation_notes)
                            <div class="mt-1 text-muted">{{ $settlement->evaluation_notes }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Card Terpisah: Riwayat & Progres Pelunasan -->
        <div class="card card-outline card-shs">
            <div class="card-header border-bottom" style="background: #f1f5f9; color: #1e293b;">
                <h3 class="card-title font-weight-bold"><i class="fas fa-history text-secondary mr-1"></i> Riwayat &amp; Progres Pelunasan</h3>
            </div>
            <div class="card-body">
                @php
                    $actionMeta = [
                        'submit'  => ['label' => 'Pengajuan Pelunasan', 'badge' => 'badge-info',    'icon' => 'fas fa-paper-plane bg-info'],
                        'approve' => ['label' => 'Disetujui',           'badge' => 'badge-success', 'icon' => 'fas fa-check bg-success'],
                        'reject'  => ['label' => 'Ditolak',             'badge' => 'badge-danger',  'icon' => 'fas fa-times bg-danger'],
                    ];
                    $roleLabels = [
                        'admin_cabang' => 'Admin Cabang',
                        'divisi_no'    => 'Divisi NO',
                        'keuangan'     => 'Keuangan',
                        'direktur'     => 'Direktur',
                        'superadmin'   => 'Superadmin TSP (Pusat)',
                    ];
                    $statusLabels = [
                        'draft'      => 'Draft',
                        'pending_no' => 'Menunggu Verifikasi Divisi NO',
                        'approved'   => 'Disetujui (Siap Bayar)',
                        'paid'       => 'Lunas / Dibayar',
                        'rejected'   => 'Ditolak',
                    ];
                    $stepOrder = ['draft' => 1, 'pending_no' => 2, 'approved' => 3, 'paid' => 4, 'rejected' => 0];
                    $currentStep = $stepOrder[$settlement->status] ?? 1;
                    $steps = [
                        1 => '1. Pengajuan',
                        2 => '2. Verifikasi Divisi NO',
                        3 => '3. Siap Bayar',
                        4 => '4. Lunas / Dibayar',
                    ];
                    $progressPct = match ($settlement->status) {
                        'draft' => 25,
                        'pending_no' => 50,
                        'approved' => 75,
                        'paid' => 100,
                        default => 100,
                    };
                    $dotColor = match ($settlement->status) {
                        'paid' => '#2E8B57',
                        'rejected' => '#dc3545',
                        default => '#F59E0B',
                    };
                    $dotGlow = match ($settlement->status) {
                        'paid' => 'rgba(46, 139, 87, 0.28)',
                        'rejected' => 'rgba(220, 53, 69, 0.28)',
                        default => 'rgba(245, 158, 11, 0.32)',
                    };
                @endphp

                <!-- 4-Step Progress Bar dengan Titik Indikator Laju -->
                <div class="mb-3 p-3 rounded border" style="background-color: #f8fafc;">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                        <span class="small font-weight-bold text-dark">Tahapan Pelunasan</span>
                        <span class="small text-muted">
                            Posisi saat ini:
                            <strong class="{{ $settlement->status === 'rejected' ? 'text-danger' : 'text-primary' }}">
                                {{ $statusLabels[$settlement->status] ?? $settlement->status }}
                            </strong>
                        </span>
                    </div>
                    <div class="position-relative my-2" style="height: 16px;">
                        <div class="progress progress-sm position-relative" style="height: 8px; top: 4px; background-color: #e2e8f0;">
                            <div class="progress-bar {{ $settlement->status === 'rejected' ? 'bg-danger' : ($settlement->status === 'paid' ? 'bg-success' : 'bg-primary') }}"
                                 role="progressbar" style="width: {{ $progressPct }}%;"></div>
                        </div>
                        <span title="Posisi progres saat ini"
                              style="position: absolute; top: 50%; left: {{ $progressPct }}%; transform: translate(-50%, -50%); width: 16px; height: 16px; border-radius: 50%; background-color: {{ $dotColor }}; border: 2.5px solid #ffffff; box-shadow: 0 0 0 3px {{ $dotGlow }}; z-index: 2;"></span>
                    </div>
                    <div class="row text-center small mt-1">
                        @foreach($steps as $num => $stepLabel)
                            @php
                                $isDone = $settlement->status === 'paid' || ($currentStep > $num);
                                $isCurrent = $settlement->status !== 'paid' && $currentStep === $num;
                            @endphp
                            <div class="col-6 col-md-3 py-1">
                                <span class="{{ $isDone ? 'text-success font-weight-bold' : ($isCurrent ? 'text-primary font-weight-bold' : 'text-muted') }}">
                                    <i class="fas {{ $isDone ? 'fa-check-circle' : ($isCurrent ? 'fa-dot-circle' : 'fa-circle') }} mr-1"></i>
                                    {{ $stepLabel }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- AdminLTE 3 Timeline -->
                @if($settlement->logs->isNotEmpty())
                    <div class="timeline mb-0">
                        @foreach($settlement->logs as $log)
                            @php
                                $actKey = strtolower((string) $log->action);
                                $meta = $actionMeta[$actKey] ?? ['label' => ucfirst($actKey), 'badge' => 'badge-secondary', 'icon' => 'fas fa-info bg-secondary'];
                                $roleName = $roleLabels[strtolower((string) $log->actor_role)] ?? $log->actor_role;
                                $fromLabel = $statusLabels[$log->from_status] ?? $log->from_status;
                                $toLabel = $statusLabels[$log->to_status] ?? $log->to_status;
                            @endphp
                            <div>
                                <i class="{{ $meta['icon'] }}"></i>
                                <div class="timeline-item border shadow-none" style="background-color: #ffffff;">
                                    <span class="time"><i class="far fa-clock mr-1"></i> {{ $log->created_at->format('d M Y, H:i') }}</span>
                                    <h3 class="timeline-header">
                                        <span class="badge {{ $meta['badge'] }} mr-1">{{ $meta['label'] }}</span>
                                        <strong>{{ $log->actor?->name ?? 'Sistem' }}</strong>
                                        <span class="text-muted font-weight-normal small">({{ $roleName }})</span>
                                    </h3>
                                    <div class="timeline-body small py-2">
                                        <div>Status: <span class="text-muted">{{ $fromLabel }}</span> &rarr; <strong class="text-primary">{{ $toLabel }}</strong></div>
                                        @if($log->notes)
                                            <div class="text-muted mt-1">{{ $log->notes }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div>
                            <i class="fas fa-clock bg-gray"></i>
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted small py-2">Belum ada riwayat aksi pada pelunasan ini.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
