@include('Backend.layout.navbar')

<div id="main">

    <!-- HEADING -->
    <div class="page-heading">
        <h3>Kategori</h3>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="row">
                <div class="col-md-9 mx-auto">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Data Kategori</h4>
                            <button class="btn btn-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTambah">
                                <i class="bi bi-plus"></i> Tambah
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover text-center align-middle">
                                    <thead>
                                        <tr>
                                            <th width="60">No</th>
                                            <th>Jenis Permohonan</th>
                                            <th>Nama Kategori</th>
                                            <th width="120">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($kategoris as $kat)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $kat->jenper->nama_jenper ?? '-' }}</td>
                                                <td>{{ $kat->nama_kategori }}</td>
                                                <td>
                                                    <button class="btn btn-warning btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalEdit{{ $kat->id_kategori }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>

                                                    <button class="btn btn-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#modalHapus{{ $kat->id_kategori }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>

                                            <!-- ================= MODAL EDIT ================= -->
                                            <div class="modal fade" id="modalEdit{{ $kat->id_kategori }}">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form action="{{ route('kategori.update', $kat->id_kategori) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')

                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Kategori</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>

                                                            <div class="modal-body">

                                                                <div class="mb-3">
                                                                    <label>Jenis Permohonan</label>
                                                                    <select name="id_jenper" class="form-control" required>
                                                                        @foreach($jenpers as $jen)
                                                                            <option value="{{ $jen->id_jenper }}"
                                                                                {{ $kat->id_jenper == $jen->id_jenper ? 'selected' : '' }}>
                                                                                {{ $jen->nama_jenper }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label>Nama Kategori</label>
                                                                    <input type="text"
                                                                        name="nama_kategori"
                                                                        class="form-control"
                                                                        value="{{ $kat->nama_kategori }}"
                                                                        required>
                                                                </div>

                                                            </div>

                                                            <div class="modal-footer">
                                                                <button class="btn btn-warning">Update</button>
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            </div>

                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- ================= MODAL HAPUS ================= -->
                                            <div class="modal fade" id="modalHapus{{ $kat->id_kategori }}">
                                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                                    <div class="modal-content">
                                                        <form action="{{ route('kategori.delete', $kat->id_kategori) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')

                                                            <div class="modal-header">
                                                                <h5 class="modal-title text-danger">Hapus Data</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>

                                                            <div class="modal-body text-center">
                                                                Yakin hapus <strong>{{ $kat->nama_kategori }}</strong> ?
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
                                                <td colspan="4">Data kosong</td>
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

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('kategori.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Jenis Permohonan</label>
                        <select name="id_jenper" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenpers as $jen)
                                <option value="{{ $jen->id_jenper }}">
                                    {{ $jen->nama_jenper }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" required>
                    </div>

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
x