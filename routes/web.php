<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDosenController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\UserImportController;
use App\Http\Controllers\AdminTendikController;
use App\Http\Controllers\AdminMahasiswaController;
use App\Http\Controllers\Admin\PengajuanController;
use App\Http\Controllers\Admin\TandaTanganController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [WelcomeController::class, 'index'])->name('welcome.index');

// Group untuk Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    // Halaman Surat Saya (Riwayat)
    Route::get('/surat-saya', [WelcomeController::class, 'suratSaya'])->name('surat.index');

    // Saat user klik "Ajukan" atau submit form, dia harus punya profil lengkap
    Route::post('/store', [WelcomeController::class, 'store'])
        ->name('welcome.surat.store')
        ->middleware('check.profile'); 
});

// =========================================================================
// PERBAIKAN: Menambahkan 'kepala_pustaka' ke dalam Middleware Admin
// =========================================================================
Route::middleware(['auth', 'role:super-admin,dosen,tendik,lektor,kaprodi,kepala_pustaka'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('/admin/import-users', [UserImportController::class, 'showImportForm'])->name('admin.import.form');
    Route::post('/admin/import-users', [UserImportController::class, 'import'])->name('admin.import.users');

    Route::get('admin/user/mahasiswa', [AdminMahasiswaController::class, 'index'])->name('admin.user.mahasiswa.index');
    Route::get('admin/user/mahasiswa/create', [AdminMahasiswaController::class, 'create'])->name('admin.user.mahasiswa.create');
    Route::post('admin/user/mahasiswa/store', [AdminMahasiswaController::class, 'store'])->name('admin.user.mahasiswa.store');
    Route::get('/admin/user/mahasiswa/{id}/edit', [AdminMahasiswaController::class, 'edit'])->name('admin.user.mahasiswa.edit');
    Route::put('admin/user/mahasiswa/{id}', [AdminMahasiswaController::class, 'update'])->name('admin.user.mahasiswa.update');
    Route::delete('admin/user/mahasiswa/{id}', [AdminMahasiswaController::class, 'destroy'])->name('admin.user.mahasiswa.destroy');

    Route::prefix('admin/user/dosen')->name('admin.user.dosen.')->group(function () {
        Route::get('/', [AdminDosenController::class, 'index'])->name('index');
        Route::get('/create', [AdminDosenController::class, 'create'])->name('create');
        Route::post('/store', [AdminDosenController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminDosenController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminDosenController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminDosenController::class, 'destroy'])->name('destroy');
        Route::post('/import', [AdminDosenController::class, 'import'])->name('import');
    });

    // --- Route Manajemen Tendik ---
    Route::prefix('admin/user/tendik')->name('admin.user.tendik.')->group(function () {
        Route::get('/', [AdminTendikController::class, 'index'])->name('index');
        Route::get('/create', [AdminTendikController::class, 'create'])->name('create');
        Route::post('/store', [AdminTendikController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminTendikController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminTendikController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminTendikController::class, 'destroy'])->name('destroy');
        Route::post('/import', [AdminTendikController::class, 'import'])->name('import');
    });

    Route::get('/admin/surat/jenis', [JenisSuratController::class, 'index'])->name('admin.surat.jenis.index');
    Route::get('/admin/surat/create', [JenisSuratController::class, 'create'])->name('admin.surat.jenis.create');
    Route::post('/admin/surat/store', [JenisSuratController::class, 'store'])->name('admin.surat.jenis.store');
    Route::get('/admin/surat/{id}/edit', [JenisSuratController::class, 'edit'])->name('admin.surat.jenis.edit');
    Route::put('/admin/surat/{id}', [JenisSuratController::class, 'update'])->name('admin.surat.jenis.update');
    Route::delete('/admin/surat/{id}', [JenisSuratController::class, 'destroy'])->name('admin.surat.jenis.destroy');

    // Route untuk halaman surat masuk/keluar TU
    Route::get('/admin/surat-masuk', [PengajuanController::class, 'suratMasuk'])->name('admin.surat.masuk');
    Route::get('/admin/surat-keluar', [PengajuanController::class, 'suratkeluar'])->name('admin.surat.keluar');
    Route::post('/admin/surat-masuk/{pengajuan}/setujui', [PengajuanController::class, 'setujuiTU'])->name('admin.surat.setujui.tu');
    Route::post('/admin/surat-masuk/{pengajuan}/tolak', [PengajuanController::class, 'tolakTU'])->name('admin.surat.tolak.tu');

    // =============================================================
    // ==        ROUTE UNTUK PROSES KAPRODI & KEPALA PUSTAKA      ==
    // =============================================================
    // PERBAIKAN: URL diubah menjadi "verifikasi-surat" agar netral untuk Kepala Pustaka & Kaprodi,
    // tetapi name() tetap menggunakan kaprodi agar tidak merusak tombol di file Blade.
    Route::get('/admin/proses/verifikasi-surat', [PengajuanController::class, 'prosesKaprodi'])->name('admin.surat.proses.kaprodi');
    Route::post('/admin/proses/verifikasi-surat/{pengajuan}/setujui', [PengajuanController::class, 'setujuiKaprodi'])->name('admin.surat.setujui.kaprodi');
    Route::post('/admin/proses/verifikasi-surat/{pengajuan}/tolak', [PengajuanController::class, 'tolakKaprodi'])->name('admin.surat.tolak.kaprodi');

    // =============================================================
    // ==        ROUTE UNTUK PROSES LEKTOR                        ==
    // =============================================================
    Route::get('/admin/proses/lektor', [PengajuanController::class, 'prosesLektor'])->name('admin.surat.proses.lektor');
    Route::post('/admin/proses/lektor/{pengajuan}/setujui', [PengajuanController::class, 'setujuiLektor'])->name('admin.surat.setujui.lektor');
    Route::post('/admin/proses/lektor/{pengajuan}/tolak', [PengajuanController::class, 'tolakLektor'])->name('admin.surat.tolak.lektor');

    // =============================================================
    // ==        ROUTE UNTUK TANDA TANGAN DIGITAL                 ==
    // =============================================================
    Route::get('/admin/pengaturan/tanda-tangan', [TandaTanganController::class, 'index'])->name('admin.tanda-tangan.index');
    Route::post('/admin/pengaturan/tanda-tangan', [TandaTanganController::class, 'store'])->name('admin.tanda-tangan.store');
});

// Route package laravel ui
Auth::routes([
    'password.confirm' => false,
    'password.email' => false,
    'password.request' => false,
    'password.update' => false,
    'password.reset' => false,
    'register' => false,
    'login' => true,
    'logout' => true,
]);

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Perbaikan: Pastikan rute cetak PDF bisa diakses oleh siapapun yang berhak (Sudah dicek di controller)
    Route::get('/surat/{pengajuan}/cetak-pdf', [PengajuanController::class, 'generatePdf'])->name('surat.cetak-pdf');
});

Route::fallback(function () {
    return redirect('/');
});