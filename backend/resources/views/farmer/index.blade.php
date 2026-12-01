@extends('layouts.admin')

@section('title', 'Petani Mitra TSP')
@section('page_title', 'Manajemen Akun Petani Mitra TSP')

@section('content')
@php $canManage = auth()->user()->hasPermission('farmers', 'create') || auth()->user()->hasPermission('farmers', 'update'); @endphp
<div class="card card-outline card-shs-green">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title font-weight-bold"><i class="fas fa-users text-success mr-1"></i> Daftar Petani Mitra</h3>
        <div class="ml-auto d-flex align-items-center">
            @if($actor->isCentralRole())
                <form action="{{ route('farmers.index') }}" method="GET" class="mr-2">
                    <select name="branch_id" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Cabang</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ (string)$branchFilter === (string)$branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
            @if(auth()->user()->hasPermission('farmers', 'create'))
                <button type="button" class="btn btn-shs-green btn-sm" data-toggle="modal" data-target="#modalAddFarmer">
                    <i class="fas fa-user-plus mr-1"></i> Daftarkan Petani
                </button>
            @endif
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable">
            <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Petani</th>
                <th>No. WA</th>
                <th>Cabang</th>
                <th>Luas (Ha)</th>
                <th>Kategori</th>
                <th>Status</th>
                @if($canManage)
                    <th class="text-center">Aksi</th>
                @endif
            </tr>
            </thead>
            <tbody>
            @foreach($farmers as $farmer)
                <tr>
                    <td class="small font-weight-bold">{{ $farmer->farmer_code }}</td>
                    <td class="font-weight-bold">{{ $farmer->full_name }}</td>
                    <td class="small"><i class="fab fa-whatsapp text-success"></i> {{ $farmer->phone_wa }}</td>
                    <td class="small">{{ $farmer->branch?->name }}</td>
                    <td class="font-weight-bold">{{ number_format((float)$farmer->total_land_area_ha, 2) }} Ha</td>
                    <td><span class="badge badge-primary text-uppercase">{{ $farmer->supplier_category }}</span></td>
                    <td>
                        <span class="badge {{ $farmer->status === 'active' ? 'badge-success' : ($farmer->status === 'blacklisted' ? 'badge-danger' : 'badge-secondary') }}">
                            {{ ucfirst($farmer->status) }}
                        </span>
                    </td>
                    @if($canManage)
                        <td class="text-center text-nowrap">
                            @if(auth()->user()->hasPermission('farmers', 'update'))
                                <button type="button" class="btn btn-xs btn-outline-primary btn-edit-farmer"
                                        data-url="{{ route('farmers.json', $farmer) }}"
                                        data-action="{{ route('farmers.update', $farmer) }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                            @endif
                            @if(auth()->user()->hasPermission('farmers', 'delete'))
                                <form action="{{ route('farmers.destroy', $farmer) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus akun petani {{ $farmer->full_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->hasPermission('farmers', 'update'))
<!-- Single Dynamic Modal Edit Petani (NIK/NPWP tidak dicetak di HTML Page Source) -->
<div class="modal fade" id="modalEditFarmer" tabindex="-1">
    <div class="modal-dialog">
        <form id="formEditFarmer" action="" method="POST" class="modal-content bg-white">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" id="editFarmerTitle">Edit Petani</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Cabang</label>
                    <select name="branch_id" id="editFarmerBranch" class="form-control form-control-sm" required>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Nama Lengkap</label>
                    <input type="text" name="full_name" id="editFarmerName" class="form-control form-control-sm" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">NIK</label>
                        <input type="text" name="nik" id="editFarmerNik" class="form-control form-control-sm">
                    </div>
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">NPWP</label>
                        <input type="text" name="npwp" id="editFarmerNpwp" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">No. WhatsApp Aktif</label>
                    <input type="text" name="phone_wa" id="editFarmerPhone" class="form-control form-control-sm" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Reset Password (opsional)</label>
                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Kosongkan jika tidak diubah">
                </div>
                <div class="form-row">
                    <div class="form-group col-4">
                        <label class="small font-weight-bold">Luas (Ha)</label>
                        <input type="number" step="0.01" name="total_land_area_ha" id="editFarmerArea" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group col-4">
                        <label class="small font-weight-bold">Kategori</label>
                        <select name="supplier_category" id="editFarmerCategory" class="form-control form-control-sm" required>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}">{{ strtoupper($key) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-4">
                        <label class="small font-weight-bold">Status</label>
                        <select name="status" id="editFarmerStatus" class="form-control form-control-sm" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="blacklisted">Blacklisted</option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Alamat</label>
                    <textarea name="address" id="editFarmerAddress" rows="2" class="form-control form-control-sm"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-green">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif

@if(auth()->user()->hasPermission('farmers', 'create'))
<div class="modal fade" id="modalAddFarmer" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('farmers.store') }}" method="POST" class="modal-content bg-white">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold">Daftarkan Akun Petani Baru</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Cabang</label>
                    <select name="branch_id" class="form-control form-control-sm" required>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }} ({{ $branch->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Nama Lengkap Petani</label>
                    <input type="text" name="full_name" class="form-control form-control-sm" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">NIK (e-KTP)</label>
                        <input type="text" name="nik" class="form-control form-control-sm">
                    </div>
                    <div class="form-group col-6">
                        <label class="small font-weight-bold">NPWP</label>
                        <input type="text" name="npwp" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">No. WhatsApp Aktif (Login)</label>
                    <input type="text" name="phone_wa" class="form-control form-control-sm" placeholder="0812xxxxxxxx" required>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Password Awal</label>
                    <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-5">
                        <label class="small font-weight-bold">Luas Lahan (Ha)</label>
                        <input type="number" step="0.01" name="total_land_area_ha" class="form-control form-control-sm" value="10" required>
                    </div>
                    <div class="form-group col-7">
                        <label class="small font-weight-bold">Kategori Mitra</label>
                        <select name="supplier_category" class="form-control form-control-sm" required>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Alamat Lahan / Domisili</label>
                    <textarea name="address" rows="2" class="form-control form-control-sm"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-shs-green">Daftarkan Petani</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    $(document).on('click', '.btn-edit-farmer', function () {
        var url = $(this).data('url');
        var action = $(this).data('action');
        $.getJSON(url, function (data) {
            $('#formEditFarmer').attr('action', action);
            $('#editFarmerTitle').text('Edit Petani — ' + data.farmer_code);
            $('#editFarmerBranch').val(data.branch_id);
            $('#editFarmerName').val(data.full_name);
            $('#editFarmerNik').val(data.nik);
            $('#editFarmerNpwp').val(data.npwp);
            $('#editFarmerPhone').val(data.phone_wa);
            $('#editFarmerArea').val(data.total_land_area_ha);
            $('#editFarmerCategory').val(data.supplier_category);
            $('#editFarmerStatus').val(data.status);
            $('#editFarmerAddress').val(data.address);
            $('#modalEditFarmer').modal('show');
        });
    });
</script>
@endpush
