@extends('layouts.admin')

@section('title', 'Petani Mitra TSP')
@section('page_title', 'Manajemen Akun Petani Mitra TSP')

@section('content')
@php $canManage = in_array($actor->role_tsp, ['superadmin', 'admin_cabang', 'kepala_cabang']); @endphp
<div class="row g-4">
    @if($canManage)
        <div class="col-lg-4">
            <div class="shs-card p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-person-plus text-success me-1"></i> Daftarkan Akun Petani</h6>
                <form action="{{ route('farmers.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Cabang</label>
                        <select name="branch_id" class="form-select form-select-sm" required>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Lengkap Petani</label>
                        <input type="text" name="full_name" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">NIK (e-KTP)</label>
                            <input type="text" name="nik" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">NPWP</label>
                            <input type="text" name="npwp" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">No. WhatsApp Aktif (Login)</label>
                        <input type="text" name="phone_wa" class="form-control form-control-sm" placeholder="0812xxxxxxxx" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Password Awal</label>
                        <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Luas Lahan (Ha)</label>
                            <input type="number" step="0.01" name="total_land_area_ha" class="form-control form-control-sm" value="10" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Kategori Mitra</label>
                            <select name="supplier_category" class="form-select form-select-sm" required>
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Lahan / Domisili</label>
                        <textarea name="address" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <button type="submit" class="btn btn-shs-green btn-sm w-100">Daftarkan Petani</button>
                </form>
            </div>
        </div>
    @endif

    <div class="{{ $canManage ? 'col-lg-8' : 'col-12' }}">
        <div class="shs-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-people text-success me-1"></i> Daftar Petani Mitra</h6>
                @if($actor->isCentralRole())
                    <form action="{{ route('farmers.index') }}" method="GET" class="d-flex gap-2">
                        <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Semua Cabang</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" {{ (string)$branchFilter === (string)$branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama & No. WA</th>
                        <th>Cabang</th>
                        <th>Luas (Ha)</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        @if($canManage)
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($farmers as $farmer)
                        <tr>
                            <td class="small fw-semibold">{{ $farmer->farmer_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $farmer->full_name }}</div>
                                <small class="text-muted"><i class="bi bi-whatsapp text-success"></i> {{ $farmer->phone_wa }}</small>
                            </td>
                            <td class="small">{{ $farmer->branch?->name }}</td>
                            <td class="fw-semibold">{{ number_format((float)$farmer->total_land_area_ha, 2) }} Ha</td>
                            <td><span class="badge badge-shs text-uppercase">{{ $farmer->supplier_category }}</span></td>
                            <td>
                                <span class="badge {{ $farmer->status === 'active' ? 'bg-success' : ($farmer->status === 'blacklisted' ? 'bg-danger' : 'bg-secondary') }}">
                                    {{ ucfirst($farmer->status) }}
                                </span>
                            </td>
                            @if($canManage)
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal" data-bs-target="#editFarmer{{ $farmer->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('farmers.destroy', $farmer) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus akun petani {{ $farmer->full_name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>

                        @if($canManage)
                            <div class="modal fade" id="editFarmer{{ $farmer->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('farmers.update', $farmer) }}" method="POST" class="modal-content">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Edit Petani — {{ $farmer->farmer_code }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Cabang</label>
                                                <select name="branch_id" class="form-select form-select-sm" required>
                                                    @foreach($branches as $branch)
                                                        <option value="{{ $branch->id }}" {{ $farmer->branch_id === $branch->id ? 'selected' : '' }}>
                                                            {{ $branch->name }} ({{ $branch->code }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Nama Lengkap</label>
                                                <input type="text" name="full_name" value="{{ $farmer->full_name }}" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="row g-2 mb-2">
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">NIK</label>
                                                    <input type="text" name="nik" value="{{ $farmer->nik }}" class="form-control form-control-sm">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">NPWP</label>
                                                    <input type="text" name="npwp" value="{{ $farmer->npwp }}" class="form-control form-control-sm">
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">No. WhatsApp Aktif</label>
                                                <input type="text" name="phone_wa" value="{{ $farmer->phone_wa }}" class="form-control form-control-sm" required>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Reset Password (opsional)</label>
                                                <input type="password" name="password" class="form-control form-control-sm" placeholder="Kosongkan jika tidak diubah">
                                            </div>
                                            <div class="row g-2 mb-2">
                                                <div class="col-4">
                                                    <label class="form-label small fw-semibold">Luas (Ha)</label>
                                                    <input type="number" step="0.01" name="total_land_area_ha" value="{{ $farmer->total_land_area_ha }}" class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-4">
                                                    <label class="form-label small fw-semibold">Kategori</label>
                                                    <select name="supplier_category" class="form-select form-select-sm" required>
                                                        @foreach($categories as $key => $label)
                                                            <option value="{{ $key }}" {{ $farmer->supplier_category === $key ? 'selected' : '' }}>{{ strtoupper($key) }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-4">
                                                    <label class="form-label small fw-semibold">Status</label>
                                                    <select name="status" class="form-select form-select-sm" required>
                                                        <option value="active" {{ $farmer->status === 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ $farmer->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        <option value="blacklisted" {{ $farmer->status === 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-2">
                                                <label class="form-label small fw-semibold">Alamat</label>
                                                <textarea name="address" rows="2" class="form-control form-control-sm">{{ $farmer->address }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sm btn-shs-green">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="{{ $canManage ? 7 : 6 }}" class="text-center text-muted py-3">Belum ada data petani pada cabang ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
