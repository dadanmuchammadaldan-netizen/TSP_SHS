@extends('layouts.admin')

@section('title', 'Kontrak TSP Aktif')
@section('page_title', 'Daftar Kontrak TSP Aktif')

@section('content')
<div class="card card-outline card-shs-green">
    <div class="card-header">
        <h3 class="card-title font-weight-bold"><i class="fas fa-file-contract text-success mr-1"></i> Kontrak Kemitraan TSP</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>No. Kontrak</th>
                <th>Petani</th>
                <th>Cabang</th>
                <th>Luas Kontrak</th>
                <th>Harga / kg</th>
                <th>Plafon Maks DP</th>
                <th>Tanggal TTD</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @foreach($contracts as $contract)
                <tr>
                    <td class="small font-weight-bold">{{ $contract->contract_no }}</td>
                    <td class="font-weight-bold">{{ $contract->farmer?->full_name }}</td>
                    <td class="small">{{ $contract->branch?->name }}</td>
                    <td class="font-weight-bold">{{ number_format((float)$contract->contracted_area_ha, 2) }} Ha</td>
                    <td>Rp {{ number_format((float)$contract->agreed_price_per_kg, 0, ',', '.') }}</td>
                    <td class="font-weight-bold text-primary">Rp {{ number_format((float)$contract->max_dp_amount, 0, ',', '.') }}</td>
                    <td class="small">{{ $contract->signed_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $contract->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                            {{ strtoupper($contract->status) }}
                        </span>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
