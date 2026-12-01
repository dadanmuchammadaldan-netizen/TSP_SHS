@extends('layouts.admin')

@section('title', 'Buat Pengajuan TSP')
@section('page_title', 'Formulir Pengajuan Calon Mitra TSP')

@section('content')
<div class="mb-3">
    <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Pengajuan
    </a>
</div>

<div class="card card-outline card-shs">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title font-weight-bold"><i class="fas fa-file-signature mr-1"></i> Isi Formulir Pengajuan Calon Mitra TSP</h3>
        <span class="badge badge-warning ml-auto p-2" id="liveTierPreview">
            Terdeteksi: TSP 1 (Silver) • Plafon DP Rp 5 jt/ha
        </span>
    </div>
    <form action="{{ route('applications.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold">Cabang PT SHS</label>
                    <select name="branch_id" class="form-control form-control-sm" required>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold">Cari & Pilih Petani Terdaftar</label>
                    <select name="farmer_id" class="form-control select2" required>
                        <option value="">-- Ketik nama / kode petani --</option>
                        @foreach($farmers as $farmer)
                            <option value="{{ $farmer->id }}">{{ $farmer->farmer_code }} — {{ $farmer->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold">Luas Tanam (Min. 10 Ha)</label>
                    <input type="number" step="0.01" min="10" name="proposed_area_ha" id="inputProposedArea" value="{{ old('proposed_area_ha', 10) }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold">Pengalaman Kerjasama (Min. 4 MT)</label>
                    <input type="number" min="4" name="season_experience_count" value="{{ old('season_experience_count', 4) }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold">Varietas Benih</label>
                    <input type="text" name="variety" value="{{ old('variety') }}" class="form-control form-control-sm" placeholder="Contoh: Inpari 32" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold">Rencana Tanggal Tanam</label>
                    <input type="date" name="planned_plant_date" value="{{ old('planned_plant_date') }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold">Rencana Tanggal Panen</label>
                    <input type="date" name="planned_harvest_date" value="{{ old('planned_harvest_date') }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-group col-md-4">
                    <label class="small font-weight-bold">Legalitas Penguasaan Lahan</label>
                    <select name="land_ownership_type" class="form-control form-control-sm" required>
                        <option value="milik_sendiri">Lahan Milik Sendiri (Sertifikat/SPPT/Girik)</option>
                        <option value="sewa">Lahan Sewa (Surat Kerjasama/Kwitansi)</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold">Latitude (Geo-tagging Lahan)</label>
                    <input type="text" name="latitude" value="{{ old('latitude') }}" class="form-control form-control-sm" placeholder="-6.351234">
                </div>
                <div class="form-group col-md-6">
                    <label class="small font-weight-bold">Longitude (Geo-tagging Lahan)</label>
                    <input type="text" name="longitude" value="{{ old('longitude') }}" class="form-control form-control-sm" placeholder="107.654321">
                </div>
            </div>

            <div class="form-group">
                <label class="small font-weight-bold">Catatan Tambahan</label>
                <textarea name="notes" rows="2" class="form-control form-control-sm" placeholder="Kelengkapan berkas KTP, NPWP, Rekening, SPTJM...">{{ old('notes') }}</textarea>
            </div>

            <!-- Panduan Kriteria TSP di bagian bawah form bergaya ID Card / Tier Card -->
            <hr class="my-3">
            <div class="mb-2 small font-weight-bold text-primary">
                <i class="fas fa-id-card mr-1"></i> Kartu Kriteria Kategori Mitra TSP &amp; Skema Uang Muka (DP)
            </div>
            <div class="row">
                <div class="col-md-3 col-6 mb-2">
                    <div class="rounded border shadow-sm overflow-hidden bg-white tsp-tier-card" data-tier="tsp_1" style="transition:all .2s;">
                        <div class="px-2 py-1 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #64748b, #94a3b8);">
                            <span class="small font-weight-bold"><i class="fas fa-medal mr-1"></i> TSP 1</span>
                            <span class="badge badge-light text-dark" style="font-size:.65rem;">SILVER</span>
                        </div>
                        <div class="p-2 small">
                            <div class="text-muted" style="font-size:.72rem;">Luas Areal Tanam</div>
                            <div class="font-weight-bold">10 – 20 Ha</div>
                            <div class="text-muted mt-1" style="font-size:.72rem;">Plafon Uang Muka</div>
                            <div class="font-weight-bold text-primary">Rp 5 jt / ha</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="rounded border shadow-sm overflow-hidden bg-white tsp-tier-card" data-tier="tsp_2" style="transition:all .2s;">
                        <div class="px-2 py-1 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #b45309, #f59e0b);">
                            <span class="small font-weight-bold"><i class="fas fa-medal mr-1"></i> TSP 2</span>
                            <span class="badge badge-light text-dark" style="font-size:.65rem;">GOLD</span>
                        </div>
                        <div class="p-2 small">
                            <div class="text-muted" style="font-size:.72rem;">Luas Areal Tanam</div>
                            <div class="font-weight-bold">20 – 30 Ha</div>
                            <div class="text-muted mt-1" style="font-size:.72rem;">Plafon Uang Muka</div>
                            <div class="font-weight-bold text-primary">Rp 7,5 jt / ha</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="rounded border shadow-sm overflow-hidden bg-white tsp-tier-card" data-tier="tsp_3" style="transition:all .2s;">
                        <div class="px-2 py-1 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #062750, #0A3D7A);">
                            <span class="small font-weight-bold"><i class="fas fa-award mr-1"></i> TSP 3</span>
                            <span class="badge badge-light text-dark" style="font-size:.65rem;">PLATINUM</span>
                        </div>
                        <div class="p-2 small">
                            <div class="text-muted" style="font-size:.72rem;">Luas Areal Tanam</div>
                            <div class="font-weight-bold">30 – 50 Ha</div>
                            <div class="text-muted mt-1" style="font-size:.72rem;">Plafon Uang Muka</div>
                            <div class="font-weight-bold text-primary">Rp 10 jt / ha</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="rounded border shadow-sm overflow-hidden bg-white tsp-tier-card" data-tier="tsp_4" style="transition:all .2s;">
                        <div class="px-2 py-1 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(90deg, #0A3D7A, #2E8B57);">
                            <span class="small font-weight-bold"><i class="fas fa-gem mr-1"></i> TSP 4</span>
                            <span class="badge badge-warning text-dark" style="font-size:.65rem;">DIAMOND</span>
                        </div>
                        <div class="p-2 small">
                            <div class="text-muted" style="font-size:.72rem;">Luas Areal Tanam</div>
                            <div class="font-weight-bold">&gt; 50 Ha</div>
                            <div class="text-muted mt-1" style="font-size:.72rem;">Plafon Uang Muka</div>
                            <div class="font-weight-bold text-success">Rp 20 jt / ha</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="small text-muted">
                * Syarat wajib: Luas tanam min. <strong>10 Ha</strong>, pengalaman kerjasama min. <strong>4 Musim Tanam berturut-turut</strong>, &amp; wajib serah 100% hasil panen.
            </div>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('applications.index') }}" class="btn btn-sm btn-secondary">Batal</a>
            <button type="submit" class="btn btn-sm btn-shs-primary">
                <i class="fas fa-paper-plane mr-1"></i> Kirim Pengajuan TSP
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function updateTierPreview() {
        var area = parseFloat($('#inputProposedArea').val() || '0');
        var text = 'Terdeteksi: Minimal 10 Ha untuk TSP';
        var tier = '';
        if (area > 50) {
            text = 'Terdeteksi: TSP 4 (Diamond) • Plafon DP Rp 20 jt/ha';
            tier = 'tsp_4';
        } else if (area > 30) {
            text = 'Terdeteksi: TSP 3 (Platinum) • Plafon DP Rp 10 jt/ha';
            tier = 'tsp_3';
        } else if (area > 20) {
            text = 'Terdeteksi: TSP 2 (Gold) • Plafon DP Rp 7,5 jt/ha';
            tier = 'tsp_2';
        } else if (area >= 10) {
            text = 'Terdeteksi: TSP 1 (Silver) • Plafon DP Rp 5 jt/ha';
            tier = 'tsp_1';
        }
        $('#liveTierPreview').text(text);
        $('.tsp-tier-card').css({ 'transform': 'none', 'box-shadow': 'none', 'border-color': '#dee2e6' });
        if (tier) {
            $('.tsp-tier-card[data-tier="' + tier + '"]').css({
                'transform': 'translateY(-2px)',
                'box-shadow': '0 0 0 2px #f59e0b',
                'border-color': '#f59e0b'
            });
        }
    }

    $('#inputProposedArea').on('input change', updateTierPreview);
    updateTierPreview();
</script>
@endpush
