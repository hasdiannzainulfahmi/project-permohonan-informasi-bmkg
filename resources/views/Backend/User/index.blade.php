@include('Backend.layout.navbar')

<div id="main">
<div class="page-heading">
    <h3>Manajemen User</h3>
</div>

<div class="page-content">
<section class="section">
<div class="row">
<div class="col-md-10 mx-auto">
<div class="card">

<div class="card-header d-flex justify-content-between">
    <h4>Data User</h4>
    <button class="btn btn-success btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#modalTambah">
        Tambah User
    </button>
</div>

<div class="card-body">
<div class="table-responsive">
<table class="table table-striped text-center">
<thead>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

@forelse ($users as $user)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>
        <span class="badge {{ $user->role == 'admin' ? 'bg-primary' : 'bg-secondary' }}">
            {{ ucfirst($user->role) }}
        </span>
    </td>
    <td>
        <button class="btn btn-warning btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalEdit{{ $user->id_user }}">
            Edit
        </button>

        <button class="btn btn-danger btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalHapus{{ $user->id_user }}">
            Hapus
        </button>
    </td>
</tr>

{{-- MODAL EDIT --}}
<div class="modal fade" id="modalEdit{{ $user->id_user }}">
<div class="modal-dialog">
<div class="modal-content">
<form action="{{ route('user.update', $user->id_user) }}" method="POST">
@csrf

<div class="modal-header">
<h5>Edit User</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<label>Nama</label>
<input type="text" name="name" class="form-control mb-2"
value="{{ $user->name }}" required>

<label>Email</label>
<input type="email" name="email" class="form-control mb-2"
value="{{ $user->email }}" required>

<label>Password (Kosongkan jika tidak diubah)</label>
<input type="password" name="password" class="form-control mb-2">

<label>Role</label>
<select name="role" class="form-control" required>
    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
    <option value="pelanggan" {{ $user->role == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
</select>

</div>

<div class="modal-footer">
<button class="btn btn-warning">Update</button>
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
</div>

</form>
</div>
</div>
</div>

{{-- MODAL HAPUS --}}
<div class="modal fade" id="modalHapus{{ $user->id_user }}">
<div class="modal-dialog modal-sm">
<div class="modal-content">
<form action="{{ route('user.delete', $user->id_user) }}" method="POST">
@csrf
<div class="modal-header">
<h5 class="text-danger">Hapus User</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body text-center">
Yakin hapus <strong>{{ $user->name }}</strong> ?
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
<td colspan="5">Data kosong</td>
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

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambah">
<div class="modal-dialog">
<div class="modal-content">
<form action="{{ route('user.store') }}" method="POST">
@csrf

<div class="modal-header">
<h5>Tambah User</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<label>Nama</label>
<input type="text" name="name" class="form-control mb-2" required>

<label>Email</label>
<input type="email" name="email" class="form-control mb-2" required>

<label>Password</label>
<input type="password" name="password" class="form-control mb-2" required>

<label>Role</label>
<select name="role" class="form-control" required>
    <option value="">-- Pilih Role --</option>
    <option value="admin">Admin</option>
    <option value="pelanggan">Pelanggan</option>
</select>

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
