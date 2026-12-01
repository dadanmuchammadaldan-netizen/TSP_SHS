@extends('layouts.admin')

@section('title', 'Master Cabang')
@section('page_title', 'Master Cabang PT Sang Hyang Seri')

@section('content')
<div class="card card-outline card-shs">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold"><i class="fas fa-building text-primary mr-1"></i> Daftar Cabang</h3>
        <button type="button" class="btn btn-shs-primary btn-sm ml-auto" data-toggle="modal" data-target="#modalAddBranch">
            <i class="fas fa-plus mr-1"></i> Tambah Cabang
        </button>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Cabang</th>
                <th>Wilayah</th>
                <th>Keyword Unit HCM</th>
                <th class="text-center">Pegawai</th>
                <th class="text-center">Petani</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($branches as $branch)
                <tr>
                    <td><span class="badge badge-primary">{{ $branch->code }}</span></td>
                    <td class="font-weight-bold">{{ $branch->name }}</td>
                    <td>{{ $branch->region ?? '-' }}</td>
                    <td><code>{{ $branch->hcm_unit_keyword ?? '-' }}</code></td>
                    <td class="text-center">{{ $branch->users_count }}</td>
                    <td class="text-center font-weight-bold text-success">{{ $branch->farmers_count }}</td>
                    <td>
                        <span class="badge {{ $branch->is_active ? 'badge-success' : 'badge-secondary' }}">
                            {{ $branch->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn btn-xs btn-outline-primary" data-toggle="modal" data-target="#editBranch{{ $branch->id }}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus cabang {{ $branch->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@foreach($branches as $branch)
<div class="modal fade" id="editBranch{{ $branch->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('branches.update', $branch) }}" method="POST" class="modal-content bg-white">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Edit Cabang — {{ $branch->name }}</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Kode Cabang</label>
                    <input type="text" name="code" value="{{ $branch->code }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Nama Cabang</label>
                    <input type="text" name="name" value="{{ $branch->name }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Wilayah</label>
                    <input type="text" name="region" value="{{ $branch->region }}" class="form-control form-control-sm">
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Kata Kunci Unit HCM</label>
                    <input type="text" name="hcm_unit_keyword" value="{{ $branch->hcm_unit_keyword }}" class="form-control form-control-sm">
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Alamat</label>
                    <textarea name="address" rows="2" class="form-control form-control-sm">{{ $branch->address }}</textarea>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1"
                           id="branchActive{{ $branch->id }}" {{ $branch->is_active ? 'checked' : '' }}>
                    <label class="form-check-label small" for="branchActive{{ $branch->id }}">Cabang Aktif</label>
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

<!-- Modal Tambah Cabang -->
<div class="modal fade" id="modalAddBranch" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('branches.store') }}" method="POST" class="modal-content bg-white">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Tambah Cabang Baru</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Kode Cabang</label>
                    <input type="text" name="code" class="form-control form-control-sm" placeholder="Contoh: SKM, JTG, PAP" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Nama Cabang</label>
                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Cabang Sukamandi" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Wilayah / Provinsi</label>
                    <input type="text" name="region" class="form-control form-control-sm" placeholder="Contoh: Jawa Barat">
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Kata Kunci Unit HCM</label>
                    <input type="text" name="hcm_unit_keyword" class="form-control form-control-sm" placeholder="Untuk auto-match unit dari DB hcm">
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Alamat</label>
                    <textarea name="address" rows="2" class="form-control form-control-sm"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-primary">Simpan Cabang</button>
            </div>
        </form>
    </div>
</div>
@endsection
