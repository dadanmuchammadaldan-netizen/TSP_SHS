@extends('layouts.admin')

@section('title', 'Mapping Role HCM')
@section('page_title', 'Mapping Role Pegawai (DB HCM -> DB TSP)')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-2"><i class="bi bi-person-gear text-primary me-1"></i> Tetapkan Role TSP</h6>
            <p class="text-muted small mb-3">Data pegawai diambil <em>read-only</em> dari DB <code>hcm</code> tanpa mengubah data sumber.</p>

            <form action="{{ route('users.assign') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Pilih Pegawai (HCM)</label>
                    <select name="hcm_user_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($hcmEmployees as $emp)
                            @php $unit = $emp->positions->last()?->unit; @endphp
                            <option value="{{ $emp->id }}">
                                {{ $emp->name }} ({{ $emp->username ?? $emp->email }}) {{ $unit ? '- ' . $unit : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Role TSP</label>
                    <select name="role_tsp" class="form-select form-select-sm" required>
                        @foreach($roles as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Cabang (Wajib untuk Role Cabang)</label>
                    <select name="branch_id" class="form-select form-select-sm">
                        <option value="">-- Kantor Pusat / Lintas Cabang --</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>
                    <label class="form-check-label small" for="is_active">Aktif di Aplikasi TSP</label>
                </div>
                <button type="submit" class="btn btn-shs-primary btn-sm w-100">Simpan Mapping Role</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shs-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-people text-primary me-1"></i> Daftar Pegawai Ter-mapping di TSP</h6>
                <form action="{{ route('users.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Cari nama / NPP...">
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Pegawai</th>
                        <th>Unit HCM</th>
                        <th>Role TSP</th>
                        <th>Cabang TSP</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($mappedUsers as $u)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->username ?? $u->email }} • NPP: {{ $u->npp ?? '-' }}</small>
                            </td>
                            <td class="small">{{ $u->hcm_unit ?? '-' }}</td>
                            <td><span class="badge badge-shs">{{ $u->roleLabel() }}</span></td>
                            <td class="small">{{ $u->branch?->name ?? 'Pusat / Semua' }}</td>
                            <td>
                                <span class="badge {{ $u->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal" data-bs-target="#editUser{{ $u->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus mapping TSP untuk {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>

                        <div class="modal fade" id="editUser{{ $u->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('users.update', $u) }}" method="POST" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Edit Role TSP — {{ $u->name }}</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Role TSP</label>
                                            <select name="role_tsp" class="form-select form-select-sm" required>
                                                @foreach($roles as $key => $label)
                                                    <option value="{{ $key }}" {{ $u->role_tsp === $key ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Cabang TSP</label>
                                            <select name="branch_id" class="form-select form-select-sm">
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
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-sm btn-shs-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">Belum ada pegawai yang di-mapping.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
