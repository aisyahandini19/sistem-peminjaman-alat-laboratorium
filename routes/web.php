
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RuangLaboratoriumController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PortalMahasiswaController;
use App\Http\Controllers\DashboardMahasiswaController;

use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\DetailTransaksiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\QrCodeMahasiswaController;

use App\Http\Controllers\PeminjamanMahasiswaController;
use App\Http\Controllers\Mahasiswa\PengembalianController as PengembalianMahasiswaController;


// ==========================================
// LANDING DAN LOGIN
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});

// Login Admin dan Petugas
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);


// ==========================================
// PORTAL MAHASISWA
// ==========================================

Route::get('/portal-mahasiswa', [PortalMahasiswaController::class, 'index'])
    ->name('portal.mahasiswa');

Route::post('/portal-mahasiswa', [PortalMahasiswaController::class, 'login'])
    ->name('portal.mahasiswa.login');

Route::post('/portal-mahasiswa/keluar', [DashboardMahasiswaController::class, 'logout'])
    ->name('portal.mahasiswa.logout');

Route::get('/portal-mahasiswa/dashboard', [DashboardMahasiswaController::class, 'index'])
    ->name('portal.mahasiswa.dashboard');


// Portal Mahasiswa Peminjaman
Route::get('/portal-mahasiswa/peminjaman', [PeminjamanMahasiswaController::class, 'index'])
    ->name('portal.mahasiswa.peminjaman');

Route::get('/portal-mahasiswa/peminjaman/{alat}/ajukan', [PeminjamanMahasiswaController::class, 'create'])
    ->name('portal.mahasiswa.peminjaman.create');

Route::post('/portal-mahasiswa/peminjaman/{alat}/ajukan', [PeminjamanMahasiswaController::class, 'store'])
    ->name('portal.mahasiswa.peminjaman.store');


// Pengembalian Portal Mahasiswa
Route::get('/portal-mahasiswa/pengembalian', [
    PengembalianMahasiswaController::class,
    'index'
])->name('portal.mahasiswa.pengembalian');

// Riwayat Transaksi Mahasiswa
Route::get('/portal-mahasiswa/riwayat', [PortalMahasiswaController::class, 'riwayat'])
    ->name('portal.mahasiswa.riwayat');

Route::get('/portal-mahasiswa/pengembalian/{id}/create', [
    PengembalianMahasiswaController::class,
    'create'
])->name('portal.mahasiswa.pengembalian.create');

Route::post('/portal-mahasiswa/pengembalian/{id}', [
    PengembalianMahasiswaController::class,
    'store'
])->name('portal.mahasiswa.pengembalian.store');


// ==========================================
// ROUTE ADMIN DAN PETUGAS
// ==========================================

Route::middleware('auth')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/admin/dashboard', function () {

        $user = Auth::user();

        abort_unless($user && $user->role === 'admin', 403);

        $statistik = [
            'jenis_alat' => \App\Models\Alat::count(),

            'total_stok' => \App\Models\Alat::sum('stok'),

            'peminjaman_aktif' => \App\Models\Peminjaman::whereNotIn(
                'status',
                ['selesai', 'ditolak']
            )->count(),

            'total_ruang' => \App\Models\RuangLaboratorium::count(),
        ];

        return view('admin.dashboard', compact('statistik'));

    })->name('admin.dashboard');


// ======================================
// QR CODE BERSAMA MAHASISWA
// KHUSUS ADMIN
// ======================================

// Menampilkan QR Code bersama
Route::get('/admin/qr-code-mahasiswa', [
    QrCodeMahasiswaController::class,
    'index'
])->name('admin.qr-code.index');

// Mengunduh QR Code PNG
Route::get('/admin/qr-code-mahasiswa/download', [
    QrCodeMahasiswaController::class,
    'download'
])->name('admin.qr-code.download');

    // DASHBOARD PETUGAS
    Route::get('/petugas/dashboard', function () {

        $user = Auth::user();

        abort_unless($user && $user->role === 'petugas', 403);

        return view('petugas.dashboard');

    })->name('petugas.dashboard');


    // DATA RUANG LABORATORIUM
    Route::resource('ruang-laboratorium', RuangLaboratoriumController::class);


    // DATA ALAT
    Route::resource('alat', AlatController::class);


    // DATA MAHASISWA
    Route::resource('mahasiswa', MahasiswaController::class);


    // ======================================
    // DATA PEMINJAMAN ADMIN DAN PETUGAS
    // ======================================

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show'])
        ->name('peminjaman.show');

    // Menyetujui pengajuan peminjaman
    Route::patch('/peminjaman/{id}/setujui', [PeminjamanController::class, 'setujui'])
        ->name('peminjaman.setujui');

    // Menolak pengajuan peminjaman
    Route::patch('/peminjaman/{id}/tolak', [PeminjamanController::class, 'tolak'])
        ->name('peminjaman.tolak');

    // Mengubah status menjadi dipinjam setelah barang diserahkan
    Route::patch('/peminjaman/{id}/tandai-dipinjam', [PeminjamanController::class, 'tandaiDipinjam'])
        ->name('peminjaman.tandai-dipinjam');


    // ======================================
    // DATA PENGEMBALIAN ADMIN DAN PETUGAS
    // ======================================

    Route::get('/pengembalian', [PengembalianController::class, 'index'])
        ->name('pengembalian.index');

    Route::get('/pengembalian/{id}', [PengembalianController::class, 'show'])
        ->name('pengembalian.show');


    // ======================================
    // LAPORAN ADMIN DAN PETUGAS
    // ======================================

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
        ->name('laporan.cetak');


    // DETAIL TRANSAKSI
    Route::get('/transaksi/{id}', [DetailTransaksiController::class, 'show'])
        ->name('transaksi.detail');


    // LOGOUT ADMIN DAN PETUGAS
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
