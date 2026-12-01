@extends('layouts.admin')

@section('title', 'Hak Akses — ' . $user->name)
@section('page_title', 'Pengaturan Hak Akses (Otorisasi) Pegawai')

@section('content')
<div class="mb-3">
    <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i> Kembali ke Mapping Role
    </a>
</div>

<div class="card card-outline card-shs">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h3 class="card-title font-weight-bold mb-0">
                <i class="fas fa-key text-warning mr-1"></i> {{ $user->name }}
            </h3>
            <div class="small text-muted">
                Username: <code>{{ $user->username ?? $user->email }}</code> •
                Role: <span class="badge badge-primary">{{ $user->roleLabel() }}</span> •
                Cabang: <span class="badge badge-success">{{ $user->branch?->name ?? 'Pusat / Semua' }}</span>
            </div>
        </div>
        <div class="ml-auto">
            <button type="button" class="btn btn-xs btn-outline-primary mr-1" id="btnCheckAll">
                <i class="fas fa-check-double mr-1"></i> Centang Semua
            </button>
            <button type="button" class="btn btn-xs btn-outline-secondary" id="btnUncheckAll">
                <i class="fas fa-times mr-1"></i> Kosongkan Semua
            </button>
        </div>
    </div>
    <form action="{{ route('users.permissions.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Modul / Menu Aplikasi</th>
                    <th class="text-center" style="width:110px;">Lihat<br><small class="text-muted">(view)</small></th>
                    <th class="text-center" style="width:110px;">Tambah<br><small class="text-muted">(create)</small></th>
                    <th class="text-center" style="width:110px;">Edit<br><small class="text-muted">(update)</small></th>
                    <th class="text-center" style="width:110px;">Hapus<br><small class="text-muted">(delete)</small></th>
                    <th class="text-center" style="width:120px;">Proses/Approve<br><small class="text-muted">(approve)</small></th>
                </tr>
                </thead>
                <tbody>
                @foreach($modules as $moduleKey => $meta)
                    @php
                        $p = $userPerms->get($moduleKey);
                        $actions = $meta['actions'];
                    @endphp
                    <tr>
                        <td class="font-weight-bold align-middle">{{ $meta['label'] }}</td>
                        @foreach(['view', 'create', 'update', 'delete', 'approve'] as $act)
                            <td class="text-center align-middle">
                                @if(in_array($act, $actions, true))
                                    @php $col = 'can_' . $act; @endphp
                                    <div class="icheck-primary d-inline">
                                        <input type="checkbox"
                                               class="perm-checkbox"
                                               name="permissions[{{ $moduleKey }}][{{ $act }}]"
                                               value="1"
                                               {{ ($p && $p->{$col}) ? 'checked' : '' }}>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <button type="submit" name="reset_default" value="1" class="btn btn-outline-warning btn-sm"
                    onclick="return confirm('Reset hak akses ke template default role {{ $user->roleLabel() }}?')">
                <i class="fas fa-undo mr-1"></i> Reset ke Default Role
            </button>
            <button type="submit" class="btn btn-shs-primary btn-sm ml-auto">
                <i class="fas fa-save mr-1"></i> Simpan Matriks Hak Akses
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $('#btnCheckAll').on('click', function () {
        $('.perm-checkbox').prop('checked', true);
    });
    $('#btnUncheckAll').on('click', function () {
        $('.perm-checkbox').prop('checked', false);
    });
</script>
@endpush
