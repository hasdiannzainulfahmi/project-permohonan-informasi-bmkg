@include('Backend.layout.navbar')

<div id="main" class="p-4 transition-colors duration-300 min-h-screen bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-300">
    
    <div class="page-heading mb-4">
        <h3 class="text-slate-800 dark:text-slate-100 font-extrabold tracking-tight">Manajemen User</h3>
    </div>

    <div class="page-content">
        <section class="section">
            <div class="card border-0 shadow-sm rounded-[2rem] overflow-hidden !bg-white dark:!bg-slate-850 transition-colors duration-300">

                <div class="card-header bg-transparent border-bottom border-slate-100 dark:border-slate-700/60 py-3.5 px-5 d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0 text-slate-800 dark:text-slate-100">Data User</h4>
                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus"></i> Tambah
                    </button>
                </div>

                <div class="card-body px-5 py-4">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover text-center align-middle !text-slate-700 dark:!text-slate-300">
                            <thead>
                                <tr class="text-muted dark:text-slate-400 border-bottom border-slate-100 dark:border-slate-700">
                                    <th class="py-3">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                <tr class="border-bottom border-slate-50 dark:border-slate-700/40">
                                    <td class="font-bold text-slate-400 dark:text-slate-500">{{ $loop->iteration }}</td>
                                    <td class="font-black text-slate-800 dark:text-slate-100">{{ $user->name }}</td>
                                    <td class="text-slate-600 dark:text-slate-400">{{ $user->email }}</td>
                                    
                                    {{-- Role Badges --}}
                                    <td>
                                        @if($user->role == 'admin')
                                            <span class="badge bg-primary px-3 py-1.5 rounded-lg text-[10px] uppercase font-bold tracking-wider">Admin</span>
                                        @else
                                            <span class="badge bg-secondary px-3 py-1.5 rounded-lg text-[10px] uppercase font-bold tracking-wider">Pelanggan</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-1.5">
                                            <button class="btn btn-warning btn-sm shadow-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEdit{{ $user->id_user }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm shadow-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalHapus{{ $user->id_user }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                {{-- MODAL EDIT DATA --}}
                                <div class="modal fade" id="modalEdit{{ $user->id_user }}" data-bs-backdrop="static" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content !bg-white dark:!bg-slate-800 transition-colors duration-300 border-0 shadow-lg rounded-4">
                                            <form action="{{ route('user.update', $user->id_user) }}" method="POST">
                                                @csrf
                                                <div class="modal-header border-bottom border-slate-100 dark:border-slate-700 px-4 py-3">
                                                    <h5 class="text-slate-800 dark:text-slate-100 font-bold mb-0">Edit User</h5>
                                                    <button type="button" class="btn-close dark:btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-start px-4 py-3 text-xs">
                                                    <div class="mb-3">
                                                        <label class="form-label font-bold text-slate-600 dark:text-slate-400">Nama</label>
                                                        <input type="text" name="name" class="form-control rounded-3 bg-transparent text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:border-[#009A7A]" value="{{ $user->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label font-bold text-slate-600 dark:text-slate-400">Email</label>
                                                        <input type="email" name="email" class="form-control rounded-3 bg-transparent text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:border-[#009A7A]" value="{{ $user->email }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label font-bold text-slate-600 dark:text-slate-400">Password (Kosongkan jika tidak diubah)</label>
                                                        <input type="password" name="password" class="form-control rounded-3 bg-transparent text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:border-[#009A7A]">
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label font-bold text-slate-600 dark:text-slate-400">Role</label>
                                                        <select name="role" class="form-select rounded-3 bg-transparent text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:border-[#009A7A]" required>
                                                            <option class="text-dark dark:bg-slate-800 dark:text-slate-100" value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                            <option class="text-dark dark:bg-slate-800 dark:text-slate-100" value="pelanggan" {{ $user->role == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top-0 px-4 pb-4">
                                                    <button type="button" class="btn btn-secondary rounded-3 text-xs font-bold" data-bs-dismiss="modal">Batal</button>
                                                    <button class="btn btn-warning rounded-3 text-xs font-bold">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                {{-- MODAL HAPUS DATA --}}
                                <div class="modal fade" id="modalHapus{{ $user->id_user }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered modal-sm">
                                        <div class="modal-content !bg-white dark:!bg-slate-800 transition-colors duration-300 border-0 shadow-lg rounded-4">
                                            <form action="{{ route('user.delete', $user->id_user) }}" method="POST">
                                                @csrf
                                                <div class="modal-header border-bottom border-slate-100 dark:border-slate-700 px-4 py-3">
                                                    <h5 class="text-danger font-bold mb-0">Hapus User</h5>
                                                    <button type="button" class="btn-close dark:btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body text-center py-4 px-3 text-slate-700 dark:text-slate-300 text-xs">
                                                    Yakin hapus pengguna bernama <strong>{{ $user->name }}</strong>?
                                                </div>
                                                <div class="modal-footer justify-content-center border-top-0 pb-4">
                                                    <button type="button" class="btn btn-secondary btn-sm rounded-3 font-bold" data-bs-dismiss="modal">Batal</button>
                                                    <button class="btn btn-danger btn-sm rounded-3 font-bold">Hapus</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-muted dark:text-slate-500 font-medium">Data kosong</td>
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

{{-- MODAL TAMBAH DATA --}}
<div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content !bg-white dark:!bg-slate-800 transition-colors duration-300 border-0 shadow-lg rounded-4">
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom border-slate-100 dark:border-slate-700 px-4 py-3">
                    <h5 class="text-slate-800 dark:text-slate-100 font-bold mb-0">Tambah User</h5>
                    <button type="button" class="btn-close dark:btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start px-4 py-3 text-xs">
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-600 dark:text-slate-400">Nama</label>
                        <input type="text" name="name" class="form-control rounded-3 bg-transparent text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:border-[#009A7A]" placeholder="Masukkan nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-600 dark:text-slate-400">Email</label>
                        <input type="email" name="email" class="form-control rounded-3 bg-transparent text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:border-[#009A7A]" placeholder="Masukkan email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-bold text-slate-600 dark:text-slate-400">Password</label>
                        <input type="password" name="password" class="form-control rounded-3 bg-transparent text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:border-[#009A7A]" placeholder="Masukkan password" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label font-bold text-slate-600 dark:text-slate-400">Role</label>
                        <select name="role" class="form-select rounded-3 bg-transparent text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:border-[#009A7A]" required>
                            <option value="" disabled selected class="text-dark dark:bg-slate-800 dark:text-slate-100">-- Pilih Role --</option>
                            <option value="admin" class="text-dark dark:bg-slate-800 dark:text-slate-100">Admin</option>
                            <option value="pelanggan" class="text-dark dark:bg-slate-800 dark:text-slate-100">Pelanggan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-secondary rounded-3 text-xs font-bold" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success rounded-3 text-xs font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
@include('Backend.layout.footer')