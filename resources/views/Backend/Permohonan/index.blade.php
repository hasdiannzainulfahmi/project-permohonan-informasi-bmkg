@include('Backend.layout.navbar')

<div id="main">
    <div class="page-heading">
        <h3>Data Permohonan</h3>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Data Permohonan</h4>
                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus"></i> Tambah
                    </button>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover text-center">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Jenis</th>
                                    <th>Instansi</th>
                                    <th>Status</th>
                                    <th>No HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                            @forelse($permohonans as $p)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                   <td>{{ $p->nama }}</td>
                                    <td>{{ $p->jenper->nama_jenper ?? '-' }}</td>
                                    <td>{{ $p->instansi }}</td>

                                    {{-- STATUS --}}
                                    <td>
                                        @if($p->status == 'pending')
                                            <span class="badge bg-secondary">Pending</span>
                                        @elseif($p->status == 'proses')
                                            <span class="badge bg-warning text-dark">Proses</span>
                                        @elseif($p->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($p->status == 'ditolak')
                                            <span class="badge bg-danger">Tolak</span>
                                        @endif
                                    </td>
                                    <td>{{ $p->no_hp }}</td>

                                    <td>
                                        <a href="{{ route('permohonan.detail', $p->id_permohonan) }}" 
                                           class="btn btn-info btn-sm">
                                           <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('permohonan.editStatus', $p->id_permohonan) }}" 
                                           class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil"></i>
                                        </a>

                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalHapus{{ $p->id_permohonan }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">Tidak ada data permohonan.</td>
                                </tr>
                            @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>
        </section>
    </div>

    {{-- MODAL HAPUS --}}
    @foreach($permohonans as $p)
    <div class="modal fade" id="modalHapus{{ $p->id_permohonan }}">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <form action="{{ route('permohonan.delete', $p->id_permohonan) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body text-center">
                        <h5>Hapus Data?</h5>
                        <p>{{ $p->user->name ?? '-' }}</p>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-danger">Hapus</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    @endforeach

@include('Backend.layout.footer')