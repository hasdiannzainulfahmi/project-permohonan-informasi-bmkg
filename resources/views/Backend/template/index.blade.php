@include('Backend.layout.navbar')

<div id="main">
    <div class="page-heading">
        <h3>Template Berkas Resmi</h3>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Data Template Berkas (Landing Page)</h4>
                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus"></i> Tambah Template
                    </button>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover text-center align-middle">
                            <thead>
                                <tr>
                                    <th width="70">No</th>
                                    <th>Nama Dokumen / Berkas</th>
                                    <th>Nama File PDF</th>
                                    <th>Ukuran</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            @forelse ($templates as $t)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-start font-bold">{{ $t->nama_dokumen }}</td>
                                    <td>
                                        <a href="{{ asset('storage/templates/' . $t->file_pdf) }}" target="_blank" class="text-danger fw-bold text-decoration-none">
                                            <i class="bi bi-file-earmark-pdf-fill"></i> {{ $t->file_pdf }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $t->ukuran_file }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ asset('storage/templates/' . $t->file_pdf) }}" download class="btn btn-info btn-sm">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapus{{ $t->id_template }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">Belum ada template berkas kosong yang diunggah.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </section>
    </div>
</div>

{{-- MODAL HAPUS --}}
@foreach($templates as $t)
<div class="modal fade" id="modalHapus{{ $t->id_template }}">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <form action="{{ route('admin.template.destroy', $t->id_template) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-body text-center">
                    <h5>Hapus Berkas?</h5>
                    <p class="mb-0 text-muted">{{ $t->nama_dokumen }}</p>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<div class="modal fade" id="modalTambah">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.template.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Unggah Template Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Dokumen Resmi</label>
                        <input type="text" name="nama_dokumen" class="form-control" placeholder="Contoh: Template Surat Permohonan Riset" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">File Formulir Kosong (PDF)</label>
                        <input type="file" name="file_pdf" class="form-control" accept=".pdf" required>
                        <small class="text-muted d-block mt-1"><i class="bi bi-info-circle"></i> Ekstensi diwajibkan format .pdf dengan ukuran maksimum 2 MB.</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>

@include('Backend.layout.footer')