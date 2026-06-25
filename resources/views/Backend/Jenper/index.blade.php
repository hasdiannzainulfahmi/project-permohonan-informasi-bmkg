@include('Backend.layout.navbar')

<div id="main">

    <div class="page-heading">
        <h3>Jenis Permohonan</h3>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="row">
                <div class="col-md-11 mx-auto">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Data Jenis Permohonan</h4>
                            <button class="btn btn-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTambah">
                                <i class="bi bi-plus"></i> Tambah
                            </button>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover text-center">
                                    <thead>
                                        <tr>
                                            <th width="50">No</th>
                                            <th>Nama Jenis</th>
                                            <th width="120">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse ($jenpers as $jen)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $jen->nama_jenper }}</td>
                                            <td>
                                                <button class="btn btn-warning btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEdit{{ $jen->id_jenper }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                <button class="btn btn-danger btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalHapus{{ $jen->id_jenper }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- ================= MODAL EDIT ================= -->
                                        <div class="modal fade" id="modalEdit{{ $jen->id_jenper }}">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <form action="{{ route('jenper.update', $jen->id_jenper) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Jenis Permohonan</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label>Nama Jenis</label>
                                                                <input type="text"
                                                                    name="nama_jenper"
                                                                    class="form-control"
                                                                    value="{{ $jen->nama_jenper }}"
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
                                        <div class="modal fade" id="modalHapus{{ $jen->id_jenper }}">
                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                <div class="modal-content">
                                                    <form action="{{ route('jenper.destroy', $jen->id_jenper) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')

                                                        <div class="modal-header">
                                                            <h5 class="modal-title text-danger">Hapus Data</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body text-center">
                                                            Yakin hapus <strong>{{ $jen->nama_jenper }}</strong> ?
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
                                            <td colspan="3">Data kosong</td>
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
            <form action="{{ route('jenper.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jenis Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Jenis</label>
                        <input type="text" name="nama_jenper" class="form-control" required>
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
