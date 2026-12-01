@extends('layouts.admin')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Sistem (Khusus Superadmin)')

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card card-outline card-shs">
            <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-cogs text-primary mr-1"></i> Konfigurasi Aplikasi & Notifikasi</h3>
            </div>
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label class="small font-weight-bold">Judul Navbar Aplikasi</label>
                        <input type="text" name="app_title"
                               value="{{ $settings['app_title'] ?? 'Trusted Supply Partner (TSP) — PT Sang Hyang Seri' }}"
                               class="form-control form-control-sm" required>
                    </div>

                    <hr>
                    <h6 class="font-weight-bold text-primary mb-3"><i class="fas fa-bell mr-1"></i> Pengaturan Suara & Polling Notifikasi</h6>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="soundEnabled"
                                   name="notification_sound_enabled" value="1"
                                   {{ ($settings['notification_sound_enabled'] ?? '1') === '1' ? 'checked' : '' }}>
                            <label class="custom-control-label small font-weight-bold" for="soundEnabled">
                                Aktifkan Suara Notifikasi Persetujuan Baru
                            </label>
                        </div>
                    </div>

                    <div class="form-row align-items-end">
                        <div class="form-group col-md-7">
                            <label class="small font-weight-bold">Jenis Nada Suara</label>
                            <select name="notification_sound_type" id="soundTypeSelect" class="form-control form-control-sm" required>
                                <option value="chime" {{ ($settings['notification_sound_type'] ?? 'chime') === 'chime' ? 'selected' : '' }}>Chime (Nada Ganda Lembut)</option>
                                <option value="bell" {{ ($settings['notification_sound_type'] ?? '') === 'bell' ? 'selected' : '' }}>Bell (Lonceng Kantor)</option>
                                <option value="soft_ping" {{ ($settings['notification_sound_type'] ?? '') === 'soft_ping' ? 'selected' : '' }}>Soft Ping (Singkat)</option>
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <button type="button" id="btnTestSound" class="btn btn-outline-primary btn-sm btn-block">
                                <i class="fas fa-volume-up mr-1"></i> Tes Suara Notifikasi
                            </button>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="small font-weight-bold">Interval Cek Notifikasi Otomatis (Detik)</label>
                        <input type="number" name="notification_poll_seconds" min="10" max="300"
                               value="{{ $settings['notification_poll_seconds'] ?? '30' }}"
                               class="form-control form-control-sm" required>
                        <small class="text-muted">Minimal 10 detik, maksimal 300 detik.</small>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-shs-primary btn-sm">
                        <i class="fas fa-save mr-1"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#btnTestSound').on('click', function () {
        var type = $('#soundTypeSelect').val();
        if (typeof window.playTspNotifSound === 'function') {
            window.playTspNotifSound(type);
        }
    });
</script>
@endpush
