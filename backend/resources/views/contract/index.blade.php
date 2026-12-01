@extends('layouts.admin')

@section('title', 'Kontrak TSP Aktif')
@section('page_title', 'Daftar Kontrak TSP Aktif')

@section('content')
<div class="shs-card p-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-text text-success me-1"></i> Kontrak Kemitraan TSP</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th>No. Kontrak</th>
                <th>Petani & Cabang</th>
                <th>Luas Kontrak</th>
                <th>Harga / kg</th>
                <th>Plafon Maks DP</th>
                <th>Tanggal TTD</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse($contracts as $contract)
                <tr>
                    <td class="small fw-bold">{{ $contract->contract_no }}</td>
                    <td>
                        <div class="fw-semibold">{{ $contract->farmer?->full_name }}</div>
                        <small class="text-muted">{{ $contract->branch?->name }}</small>
                    </td>
                    <td class="fw-semibold">{{ number_format((float)$contract->contracted_area_ha, 2) }} Ha</td>
                    <td>Rp {{ number_format((float)$contract->agreed_price_per_kg, 0, ',', '.') }}</td>
                    <td class="fw-semibold text-primary">Rp {{ number_format((float)$contract->max_dp_amount, 0, ',', '.') }}</td>
                    <td class="small">{{ $contract->signed_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $contract->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ strtoupper($contract->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-3">Belum ada kontrak TSP aktif.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
