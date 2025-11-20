<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AntrianDisplayController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\FarmasiController;
use App\Http\Controllers\JadwalDokterController;
use App\Models\JadwalDokter;

// Route Model Binding untuk jadwal_dokter
Route::bind('jadwal_dokter', function ($value) {
    return JadwalDokter::findOrFail($value);
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Pasien, Dokter, Antrian (Admin only)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Pasien
    Route::resource('pasien', PasienController::class);
    Route::get('pasien/search', [PasienController::class, 'search'])->name('pasien.search');
    Route::get('pasien/{pasien}/kartu', [PasienController::class, 'printKartu'])->name('pasien.kartu');

    // Dokter
    Route::resource('dokter', DokterController::class);
    Route::post('dokter/{dokter}/toggle-status', [DokterController::class, 'toggleStatus'])->name('dokter.toggle-status');

    // Farmasi
    Route::resource('farmasi', FarmasiController::class);

    // Jadwal Dokter
    Route::resource('jadwal-dokter', JadwalDokterController::class);

    // Antrian
    Route::resource('antrian', AntrianController::class);
    Route::post('antrian/panggil', [AntrianController::class, 'panggilAntrian'])->name('antrian.panggil');
    Route::get('antrian/display/data', [AntrianController::class, 'getAntrianDisplay'])->name('antrian.display.data');
});

// Rekam Medis (Admin + Dokter)
Route::middleware(['auth', 'role:admin,dokter'])->group(function () {
    Route::resource('rekam-medis', RekamMedisController::class);
    Route::get('rekam-medis/{rekamMedis}/print', [RekamMedisController::class, 'print'])->name('rekam-medis.print');
});

// Resep (Admin + Dokter + Farmasi)
Route::middleware(['auth', 'role:admin,dokter,farmasi'])->group(function () {
    Route::resource('resep', ResepController::class);
    Route::post('resep/{resep}/status', [ResepController::class, 'updateStatus'])->name('resep.update-status');
    Route::get('resep/{resep}/print', [ResepController::class, 'print'])->name('resep.print');
    Route::get('api/resep/{resep}/detail', [ResepController::class, 'getDetail'])->name('resep.detail');
});

// Pembayaran (Admin + Farmasi)
Route::middleware(['auth', 'role:admin,farmasi'])->group(function () {
    Route::resource('pembayaran', PembayaranController::class);
    Route::post('pembayaran/{pembayaran}/status', [PembayaranController::class, 'updateStatus'])->name('pembayaran.update-status');
    Route::get('pembayaran/{pembayaran}/print', [PembayaranController::class, 'print'])->name('pembayaran.print');
    Route::get('pembayaran/midtrans/finish', [PembayaranController::class, 'midtransFinish'])->name('pembayaran.midtrans.finish');
});

// Midtrans notification (tanpa auth karena dipanggil oleh Midtrans)
Route::post('pembayaran/midtrans/notification', [PembayaranController::class, 'midtransNotification'])->name('pembayaran.midtrans.notification');

// Laporan (Admin saja)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/kunjungan', [LaporanController::class, 'kunjungan'])->name('laporan.kunjungan');
    Route::get('laporan/obat', [LaporanController::class, 'obat'])->name('laporan.obat');
});

// Pendaftaran Publik (untuk pasien)
Route::get('pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::post('pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('pendaftaran/{antrian}/struk', [PendaftaranController::class, 'struk'])->name('pendaftaran.struk');

// Display Antrian (untuk layar TV) - publik
Route::get('display', [AntrianDisplayController::class, 'index'])->name('antrian.display');
Route::get('display/data', [AntrianDisplayController::class, 'getData'])->name('antrian.display.ajax');
Route::get('display/menunggu', [AntrianDisplayController::class, 'getMenunggu'])->name('antrian.display.menunggu');
Route::get('display/dokter/{dokter}', [AntrianDisplayController::class, 'getByDokter'])->name('antrian.display.dokter');
