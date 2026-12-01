@extends('layouts.admin')

@section('title', 'Mapping Role HCM')
@section('page_title', 'Mapping Role Pegawai (DB HCM -> DB TSP)')

@section('content')
<div class="card card-outline card-shs">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold"><i class="fas fa-user-shield text-primary mr-1"></i> Daftar Pegawai Ter-mapping di TSP</h3>
        <button type="button" class="btn btn-shs-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalAssignUser">
            <i class="fas fa-user-plus mr-1"></i> Tetapkan Role Pegawai
        </button>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>Nama Pegawai</th>
                <th>Username / Email</th>
                <th>NPP</th>
                <th>Unit HCM</th>
                <th>Role TSP</th>
                <th>Cabang TSP</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($mappedUsers as $u)
                <tr>
                    <td class="font-weight-bold">{{ $u->name }}</td>
                    <td class="small">{{ $u->username ?? $u->email }}</td>
                    <td class="small">{{ $u->npp ?? '-' }}</td>
                    <td class="small">{{ $u->hcm_unit ?? '-' }}</td>
                    <td><span class="badge badge-primary">{{ $u->roleLabel() }}</span></td>
                    <td class="small">{{ $u->branch?->name ?? 'Pusat / Semua' }}</td>
                    <td>
                        <span class="badge {{ $u->is_active ? 'badge-success' : 'badge-secondary' }}">
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('users.permissions', $u) }}" class="btn btn-xs btn-outline-warning" title="Atur Hak Akses">
                            <i class="fas fa-key"></i>
                        </a>
                        <button type="button" class="btn btn-xs btn-outline-primary" data-toggle="modal" data-target="#editUser{{ $u->id }}" title="Edit Role/Cabang">
                            <i class="fas fa-edit"></i>
                        </button>
                        @if($u->id !== auth()->id())
                            <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus mapping TSP untuk {{ $u->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@foreach($mappedUsers as $u)
<div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('users.update', $u) }}" method="POST" class="modal-content bg-white">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Edit Role TSP — {{ $u->name }}</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Role TSP</label>
                    <select name="role_tsp" class="form-control form-control-sm" required>
                        @foreach($roles as $key => $label)
                            <option value="{{ $key }}" {{ $u->role_tsp === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Cabang TSP</label>
                    <select name="branch_id" class="form-control form-control-sm">
                        <option value="">-- Kantor Pusat / Lintas Cabang --</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ $u->branch_id === $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }} ({{ $branch->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1"
                           id="userActive{{ $u->id }}" {{ $u->is_active ? 'checked' : '' }}>
                    <label class="form-check-label small" for="userActive{{ $u->id }}">Aktif di Aplikasi TSP</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<!-- Modal Assign Role Pegawai HCM (Searchable Select2) -->
<div class="modal fade" id="modalAssignUser" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('users.assign') }}" method="POST" class="modal-content bg-white">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Tetapkan Role TSP Pegawai HCM</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Ketik minimal 2 huruf (nama, username, atau NPP) untuk mencari pegawai dari DB <code>hcm</code>.</p>
                <div class="form-group">
                    <label class="small font-weight-bold">Cari & Pilih Pegawai (HCM)</label>
                    <select name="hcm_user_id" id="selectHcmEmployee" class="form-control" required></select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Role TSP</label>
                    <select name="role_tsp" class="form-control form-control-sm" required>
                        @foreach($roles as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Cabang (Wajib untuk Role Cabang)</label>
                    <select name="branch_id" class="form-control form-control-sm">
                        <option value="">-- Kantor Pusat / Lintas Cabang --</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>
                    <label class="form-check-label small" for="is_active">Aktif di Aplikasi TSP</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-primary">Simpan Mapping Role</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#selectHcmEmployee').select2({
            theme: 'bootstrap4',
            width: '100%',
            dropdownParent: $('#modalAssignUser'),
            placeholder: '-- Pilih atau ketik nama / username / NPP --',
            minimumInputLength: 0,
            ajax: {
                url: '{{ route('users.search-hcm') }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { q: params.term };
                },
                processResults: function (data) {
                    return { results: data.results || [] };
                },
                cache: true
            }
        });
    });
</script>
@endpush
