@include('Backend.layout.navbar')

<!-- MAIN -->
<div id="main">

    <!-- HEADING -->
    <div class="page-heading">
        <h3>Pembayaran</h3>
    </div>
    <!-- CONTENT -->
    <div class="page-content">
        <section class="section">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Data Pembayaran</h4>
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
                                            <th width="60">No</th>
                                            <th class="text-start">Metode Pembayaran</th>
                                            <th class="text-start">No Pembayaran</th>
                                            <th width="120">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse ($pembayarans as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-start">{{ $item->metode_pembayaran }}</td>
                                            <td class="text-start">{{ $item->no_pembayaran }}</td>
                                            <td>
                                                <button class="btn btn-warning btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEdit{{ $item->id_pembayaran }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-danger btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalHapus{{ $item->id_pembayaran }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        {{-- MODAL EDIT --}}
                                        <div class="modal fade" id="modalEdit{{ $item->id_pembayaran }}">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <form action="{{ route('pembayaran.update', $item->id_pembayaran) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Pembayaran</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <label>Metode Pembayaran</label>
                                                            <input type="text" name="metode_pembayaran"
                                                                class="form-control mb-2"
                                                                value="{{ $item->metode_pembayaran }}" required>

                                                            <label>No Pembayaran</label>
                                                            <input type="text" name="no_pembayaran"
                                                                class="form-control"
                                                                value="{{ $item->no_pembayaran }}" required>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button class="btn btn-warning">Update</button>
                                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- MODAL HAPUS --}}
                                        <div class="modal fade" id="modalHapus{{ $item->id_pembayaran }}">
                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                <div class="modal-content">
                                                    <form action="{{ route('pembayaran.delete', $item->id_pembayaran) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title text-danger">Hapus Data</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            Yakin hapus <strong>{{ $item->metode_pembayaran }}</strong>?
                                                        </div>
                                                        <div class="modal-footer justify-content-center">
                                                            <button class="btn btn-danger btn-sm">Hapus</button>
                                                            <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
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
        </section>
    </div>

<!-- END MAIN -->

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('pembayaran.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label>Metode Pembayaran</label>
                    <input type="text" name="metode_pembayaran" class="form-control mb-2" required>

                    <label>No Pembayaran</label>
                    <input type="text" name="no_pembayaran" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('Backend.layout.footer')
