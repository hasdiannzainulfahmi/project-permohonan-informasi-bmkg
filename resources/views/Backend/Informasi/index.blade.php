@include('Backend.layout.navbar')

<div id="main">
<div class="page-heading">
    <h3>Informasi</h3>
</div>

<div class="page-content">
<section class="section">
<div class="row">
<div class="col-md-10 mx-auto">
<div class="card">

<div class="card-header d-flex justify-content-between">
    <h4>Data Informasi</h4>
    <button class="btn btn-success btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalTambah">
        Tambah
    </button>
</div>

<div class="card-body">
<div class="table-responsive">
<table class="table table-striped text-center ">
<thead>
<tr>
    <th>No</th>
    <th>Jenis Informasi</th>
    <th>Nama Informasi</th>
    <th>Satuan</th>
    <th>Tarif</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

@forelse ($informasis as $info)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $info->jenper->nama_jenper ?? '-' }}</td>
    <td>{{ $info->nama_informasi }}</td>
    <td>{{ $info->satuan }}</td>
    <td>{{ $info->tarif }}</td>
 <td class="d-flex gap-1 flex-nowrap align-items-center">
    <button class="btn btn-warning btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalEdit{{ $info->id_informasi }}">
        <i class="bi bi-pencil"></i>
    </button>

    <button class="btn btn-danger btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalHapus{{ $info->id_informasi }}">
        <i class="bi bi-trash"></i>
    </button>
</td>
</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit{{ $info->id_informasi }}">
<div class="modal-dialog">
<div class="modal-content">
<form action="{{ route('informasi.update', $info->id_informasi) }}" method="POST">
@csrf

<div class="modal-header">
<h5>Edit Informasi</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<label>Jenis Perawatan</label>
<select name="id_jenper" class="form-control mb-2" required>
@foreach($jenpers as $jenper)
<option value="{{ $jenper->id_jenper }}"
{{ $info->id_jenper == $jenper->id_jenper ? 'selected' : '' }}>
{{ $jenper->nama_jenper }}
</option>
@endforeach
</select>

<label>Nama Informasi</label>
<input type="text" name="nama_informasi"
class="form-control mb-2"
value="{{ $info->nama_informasi }}" required>

<label>Satuan</label>
<input type="text" name="satuan"
class="form-control mb-2"
value="{{ $info->satuan }}" required>

<label>Tarif</label>
<input type="text" name="tarif"
class="form-control"
value="{{ $info->tarif }}" required>

</div>

<div class="modal-footer">
<button class="btn btn-warning">Update</button>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
</div>

</form>
</div>
</div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="modalHapus{{ $info->id_informasi }}">
<div class="modal-dialog modal-sm">
<div class="modal-content">
<form action="{{ route('informasi.delete', $info->id_informasi) }}" method="POST">
@csrf
<div class="modal-header">
<h5 class="text-danger">Hapus Data</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body text-center">
Yakin hapus <strong>{{ $info->nama_informasi }}</strong> ?
</div>
<div class="modal-footer justify-content-center">
<button class="btn btn-danger btn-sm">Hapus</button>
<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
</div>
</form>
</div>
</div>
</div>

@empty
<tr>
<td colspan="6">Data kosong</td>
</tr>
@endforelse

</tbody>
</table>
</div>
</div>

</div>
</div>
</div>
</section>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
<div class="modal-dialog">
<div class="modal-content">
<form action="{{ route('informasi.store') }}" method="POST">
@csrf

<div class="modal-header">
<h5>Tambah Informasi</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<label>Jenis Perawatan</label>
<select name="id_jenper" class="form-control mb-2" required>
<option value="">-- Pilih Jenis --</option>
@foreach($jenpers as $jenper)
<option value="{{ $jenper->id_jenper }}">
{{ $jenper->nama_jenper }}
</option>
@endforeach
</select>

<label>Nama Informasi</label>
<input type="text" name="nama_informasi" class="form-control mb-2" required>

<label>Satuan</label>
<input type="text" name="satuan" class="form-control mb-2" required>

<label>Tarif</label>
<input type="text" name="tarif" class="form-control" required>

</div>

<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
<button class="btn btn-success">Simpan</button>
</div>

</form>
</div>
</div>
</div>

@include('Backend.layout.footer')
