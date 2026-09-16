<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\JenperController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TemplateController;
use App\Http\Middleware\AdminMiddleware;
use App\Models\Template;

/*
|--------------------------------------------------------------------------
| Public Routes (Guest / Landing Page)
|--------------------------------------------------------------------------
*/

// FIXED: Hanya ada SATU route '/' untuk Landing Page sebelum login agar tidak tabrakan
Route::get('/', function () {
    // Mengambil data berkas template kosong agar tampil di depan sebelum login
    $templates = Template::latest()->get();
    return view('backend.layout.main', compact('templates'));
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Frontend Routes (User / Pelanggan)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/home', [FrontController::class, 'index'])->name('home');
    Route::get('/form_permohonan', [FrontController::class, 'permohonan'])->name('permohonan.form');
    Route::post('/permohonan', [FrontController::class, 'simpan'])->name('permohonan.simpan');
    Route::get('/get-kategori-informasi/{id}', [FrontController::class, 'getKategoriInformasi']);
    Route::get('/form_pembayaran', [FrontController::class, 'form_pembayaran'])->name('pembayaran.form');
    Route::get('/monitoring', [FrontController::class, 'monitoring'])->name('monitoring');
    Route::post('/permohonan/{id}/update-bukti-pembayaran', [FrontController::class, 'updateBuktiPembayaran'])->name('permohonan.update.bukti');
    Route::get('/invoice/{id}', [FrontController::class, 'downloadInvoice'])->name('invoice.download');
    Route::get('/_data_invoice/{id}', [FrontController::class, 'showInvoice'])->name('invoice.data');
    Route::get('/permohonan/selesai/{id}', [FrontController::class, 'end'])->name('permohonan.selesai');
    Route::get('/notif/read/{id}', [FrontController::class, 'readNotif'])->name('notif.read');
});

/*
|--------------------------------------------------------------------------
| Backend Routes (Admin Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', AdminMiddleware::class])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // FIXED: Route Manajemen Template Berkas dipindahkan ke sini (Selevel dengan /user)
    // URL diubah menjadi /admin-template agar CSS aset tidak pecah akibat URL bertingkat
    Route::get('/admin-template', [TemplateController::class, 'index'])->name('admin.template.index');
    Route::post('/admin-template/store', [TemplateController::class, 'store'])->name('admin.template.store');
    Route::delete('/admin-template/destroy/{id}', [TemplateController::class, 'destroy'])->name('admin.template.destroy');


    // Jenper
    Route::prefix('jenper')->group(function () {
        Route::get('/', [JenperController::class, 'index'])->name('jenper.index');
        Route::post('/store', [JenperController::class, 'store'])->name('jenper.store');
        Route::put('/update/{id}', [JenperController::class, 'update'])->name('jenper.update');
        Route::delete('/delete/{id}', [JenperController::class, 'destroy'])->name('jenper.destroy');
    });

    // Informasi
    Route::prefix('informasi')->group(function () {
        Route::get('/', [InformasiController::class, 'index'])->name('informasi.index');
        Route::post('/store', [InformasiController::class, 'store'])->name('informasi.store');
        Route::post('/update/{id}', [InformasiController::class, 'update'])->name('informasi.update');
        Route::post('/delete/{id}', [InformasiController::class, 'destroy'])->name('informasi.delete');
    });

    // Pembayaran
    Route::prefix('pembayaran')->group(function () {
        Route::get('/', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('/store', [PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::post('/update/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update');
        Route::post('/delete/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.delete');
    });

    // Permohonan
    Route::prefix('permohonan')->group(function () {
        Route::get('/', [PermohonanController::class, 'index'])->name('permohonan.index');
        Route::post('/store', [PermohonanController::class, 'store'])->name('permohonan.store');
        Route::put('/update/{id}', [PermohonanController::class, 'update'])->name('permohonan.update');
        Route::get('/edit-status/{id}', [PermohonanController::class, 'editStatus'])->name('permohonan.editStatus');
        Route::post('/update-status/{id}', [PermohonanController::class, 'updateStatus'])->name('permohonan.updateStatus');
        Route::delete('/delete/{id}', [PermohonanController::class, 'destroy'])->name('permohonan.delete');
        Route::get('/{id}', [PermohonanController::class, 'show'])->name('permohonan.show');
        Route::get('/notif/read/{id}', [PermohonanController::class, 'readNotif'])->name('permohonan.notif.read');
        Route::get('/detail/{id}', [PermohonanController::class, 'detailPemohon'])->name('permohonan.detail');
    });

    // User Management
    Route::get('/user', [AuthController::class, 'index'])->name('user.index');
    Route::post('/user/store', [AuthController::class, 'store'])->name('user.store');
    Route::post('/user/update/{id}', [AuthController::class, 'update'])->name('user.update');
    Route::post('/user/delete/{id}', [AuthController::class, 'delete'])->name('user.delete');
});