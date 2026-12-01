@extends('layouts.admin')

@section('title', 'Master Cabang')
@section('page_title', 'Master Cabang PT Sang Hyang Seri')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle text-primary me-1"></i> Tambah Cabang Baru</h6>
            <form action="{{ route('branches.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kode Cabang</label>
                    <input type="text" name="code" class="form-control form-control-sm" placeholder="Contoh: SKM, JTG, PAP" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Nama Cabang</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Cabang Sukamandi" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Wilayah / Provinsi</label>
                    <input type="text" name="region" class="form-control form-control-sm" placeholder="Contoh: Jawa Barat">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kata Kunci Unit HCM</label>
                    <input type="text" name="hcm_unit_keyword" class="form-control form-control-sm" placeholder="Untuk auto-match unit dari DB hcm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat</label>
                    <textarea name="address" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <button type="submit" class="btn btn-shs-primary btn-sm w-100">Simpan Cabang</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="shs-card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-building text-primary me-1"></i> Daftar Cabang</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Cabang</th>
                        <th>Wilayah</th>
                        <th class="text-center">Pegawai</th>
                        <th class="text-center">Petani</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($branches as $branch)
                        <tr>
                            <td><span class="badge badge-shs">{{ $branch->code }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $branch->name }}</div>
                                <small class="text-muted">HCM Keyword: {{ $branch->hcm_unit_keyword ?? '-' }}</small>
                            </td>
                            <td class="small">{{ $branch->region ?? '-' }}</td>
                            <td class="text-center">{{ $branch->users_count }}</td>
                            <td class="text-center fw-bold text-success">{{ $branch->farmers_count }}</td>
                            <td>
                                <span class="badge {{ $branch->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $branch->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal" data-bs-target="#editBranch{{ $branch->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus cabang {{ $branch->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editBranch{{ $branch->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('branches.update', $branch) }}" method="POST" class="modal-content">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Edit Cabang — {{ $branch->name }}</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Kode Cabang</label>
                                            <input type="text" name="code" value="{{ $branch->code }}" class="form-control form-control-sm" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Nama Cabang</label>
                                            <input type="text" name="name" value="{{ $branch->name }}" class="form-control form-control-sm" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Wilayah</label>
                                            <input type="text" name="region" value="{{ $branch->region }}" class="form-control form-control-sm">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Kata Kunci Unit HCM</label>
                                            <input type="text" name="hcm_unit_keyword" value="{{ $branch->hcm_unit_keyword }}" class="form-control form-control-sm">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Alamat</label>
                                            <textarea name="address" rows="2" class="form-control form-control-sm">{{ $branch->address }}</textarea>
                                        </div>
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                                   id="branchActive{{ $branch->id }}" {{ $branch->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="branchActive{{ $branch->id }}">Cabang Aktif</label>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-sm btn-shs-primary">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
