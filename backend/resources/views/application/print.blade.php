<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pengajuan TSP — {{ $application->application_no }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/favicon-32x32.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <style>
        body {
            background: #e9eef5;
            font-family: 'Segoe UI', system-ui, -apple-system, Arial, sans-serif;
            color: #1e293b;
        }
        .sheet {
            max-width: 210mm;
            min-height: 297mm;
            margin: 18px auto;
            background: #fff;
            padding: 16mm 18mm;
            box-shadow: 0 8px 30px rgba(10, 61, 122, 0.12);
        }
        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px double #0A3D7A;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop-surat img { height: 48px; width: auto; object-fit: contain; }
        .kop-title { text-align: center; flex: 1; padding: 0 12px; }
        .kop-title h5 { margin: 0; font-weight: 800; color: #0A3D7A; letter-spacing: .4px; }
        .kop-title small { color: #2E8B57; font-weight: 700; display: block; }
        .section-bar {
            background: linear-gradient(90deg, #062750, #0A3D7A, #2E8B57);
            color: #fff;
            font-weight: 700;
            font-size: 0.82rem;
            padding: 5px 10px;
            border-radius: 4px;
            margin: 14px 0 8px;
        }
        .info-table td { padding: 4px 8px; font-size: 0.85rem; vertical-align: top; }
        .info-table td.label-col { width: 32%; color: #475569; font-weight: 600; }
        .ttd-box { margin-top: 28px; font-size: 0.84rem; text-align: center; }
        .ttd-space { height: 64px; }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .sheet { margin: 0; box-shadow: none; padding: 10mm 12mm; max-width: 100%; }
            .section-bar { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
<div class="no-print text-center py-3 bg-dark text-white">
    <button onclick="window.print()" class="btn btn-warning btn-sm font-weight-bold mr-2">
        <i class="fas fa-print mr-1"></i> Cetak / Simpan PDF (A4)
    </button>
    <a href="{{ route('applications.show', $application) }}" class="btn btn-outline-light btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
</div>

<div class="sheet">
    <div class="kop-surat">
        <img src="{{ asset('images/logo/logo_danantara.png') }}" alt="Danantara Indonesia">
        <div class="kop-title">
            <h5>PT SANG HYANG SERI (PERSERO)</h5>
            <small>PROGRAM TRUSTED SUPPLY PARTNER (TSP)</small>
            <div class="small text-muted">FORMULIR PENGAJUAN &amp; VERIFIKASI CALON MITRA</div>
        </div>
        <img src="{{ asset('images/logo/logo_shs_official.png') }}" alt="Sang Hyang Seri">
    </div>

    <div class="d-flex justify-content-between small mb-2">
        <div><strong>No. Pengajuan:</strong> {{ $application->application_no }}</div>
        <div><strong>Cabang:</strong> {{ $application->branch?->name }} ({{ $application->branch?->code }})</div>
        <div><strong>Tanggal:</strong> {{ $application->created_at->format('d/m/Y') }}</div>
    </div>

    <div class="section-bar">A. DATA CALON MITRA PETANI</div>
    <table class="table table-sm table-bordered info-table mb-2">
        <tr>
            <td class="label-col">Kode &amp; Nama Petani</td>
            <td><strong>{{ $application->farmer?->farmer_code }}</strong> — {{ $application->farmer?->full_name }}</td>
        </tr>
        <tr>
            <td class="label-col">NIK / NPWP</td>
            <td>{{ $application->farmer?->nik ?? '-' }} / {{ $application->farmer?->npwp ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Nomor WhatsApp Aktif</td>
            <td>{{ $application->farmer?->phone_wa ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Rekening Bank</td>
            <td>{{ $application->farmer?->bank_name ?? '-' }} — {{ $application->farmer?->bank_account_number ?? '-' }} (a.n. {{ $application->farmer?->bank_account_name ?? $application->farmer?->full_name }})</td>
        </tr>
        <tr>
            <td class="label-col">Alamat Lahan / Domisili</td>
            <td>{{ $application->farmer?->address ?? '-' }}</td>
        </tr>
    </table>

    <div class="section-bar">B. DATA TEKNIS PENANGKARAN &amp; JADWAL</div>
    <table class="table table-sm table-bordered info-table mb-2">
        <tr>
            <td class="label-col">Luas Tanam &amp; Kategori TSP</td>
            <td><strong>{{ number_format((float)$application->proposed_area_ha, 2) }} Ha</strong> ({{ strtoupper($application->proposed_tier) }})</td>
        </tr>
        <tr>
            <td class="label-col">Varietas Benih</td>
            <td>{{ $application->variety }}</td>
        </tr>
        <tr>
            <td class="label-col">Pengalaman Kerjasama</td>
            <td>{{ $application->season_experience_count }} Musim Tanam berturut-turut</td>
        </tr>
        <tr>
            <td class="label-col">Rencana Tanam / Panen</td>
            <td>{{ $application->planned_plant_date->format('d M Y') }} s/d {{ $application->planned_harvest_date->format('d M Y') }}</td>
        </tr>
        <tr>
            <td class="label-col">Legalitas Lahan &amp; Geo-tagging</td>
            <td>{{ $application->land_ownership_type === 'milik_sendiri' ? 'Lahan Milik Sendiri' : 'Lahan Sewa' }} | Koordinat: {{ $application->latitude ?? '-' }}, {{ $application->longitude ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label-col">Status Tahapan Saat Ini</td>
            <td><strong>{{ $application->stageLabel() }}</strong></td>
        </tr>
    </table>

    <div class="section-bar">C. RIWAYAT VERIFIKASI &amp; DISPOSISI</div>
    <table class="table table-sm table-bordered info-table mb-2">
        <thead class="thead-light">
        <tr>
            <th>Tanggal</th>
            <th>Petugas (Peran)</th>
            <th>Tahap</th>
            <th>Aksi &amp; Catatan</th>
        </tr>
        </thead>
        <tbody>
        @foreach($application->logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d/m/Y') }}</td>
                <td>{{ $log->actor?->name ?? 'Sistem' }} ({{ $log->actor_role }})</td>
                <td>{{ $log->from_stage }} &rarr; {{ $log->to_stage }}</td>
                <td><strong>{{ strtoupper($log->action) }}</strong> {{ $log->notes ? '— ' . $log->notes : '' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div class="row ttd-box">
        <div class="col-4">
            <div>Calon Mitra Petani,</div>
            <div class="ttd-space"></div>
            <div class="font-weight-bold">( {{ $application->farmer?->full_name }} )</div>
        </div>
        <div class="col-4">
            <div>Petugas Verifikasi Cabang,</div>
            <div class="ttd-space"></div>
            <div class="font-weight-bold">( {{ $application->submitter?->name ?? '........................' }} )</div>
        </div>
        <div class="col-4">
            <div>Mengetahui, Kepala Cabang</div>
            <div class="ttd-space"></div>
            <div class="font-weight-bold">( ........................................ )</div>
        </div>
    </div>
</div>
</body>
</html>
