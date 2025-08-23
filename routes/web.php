<?php

use App\Http\Controllers\AnalysisController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KampusController;
use App\Http\Controllers\GedungController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\SaranaController;
use App\Http\Controllers\SaranaQrCodeController;
use App\Http\Controllers\PrasaranaController;
use App\Http\Controllers\PeminjamanSaranaController;
use App\Http\Controllers\PeminjamanPrasaranaController;
use App\Http\Controllers\JadwalPerkuliahanController;
use App\Http\Controllers\KategoriSaranaController;
use App\Http\Controllers\JenisSaranaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HilangController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ResultTestController;
use App\Http\Controllers\InventarisirController;
use App\Http\Controllers\PerbaikanController;
use App\Http\Controllers\TidakDigunakanController;
use App\Http\Controllers\DosenJadwalController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\LaporanController;


// -------------------------------- Landing Page --------------------------------

// Beranda
Route::get('/', [HomeController::class, 'index'])->name('beranda');

// Menu Profil, Sarana, dan Prasarana
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/kepuasan', [PageController::class, 'kepuasan'])->name('kepuasan');
Route::get('/denah', [PageController::class, 'denah'])->name('denah');
Route::get('/sarana', [PageController::class, 'sarana'])->name('sarana');
Route::get('/prasarana', [PageController::class, 'prasarana'])->name('prasarana');
Route::get('/pemakaian_prasarana', [PageController::class, 'pemakaian_prasarana'])->name('pemakaian_prasarana');
Route::get('/pemakaian_sarana', [PageController::class, 'pemakaian_sarana'])->name('pemakaian_sarana');

// ---------------------------------------------------------------- Back End ----------------------------------------------------------
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerStore'])->name('register.store');
Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'loginStore'])->name('loginStore');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::get('/logout', [AuthController::class, 'logout']);

    // Mahasiswa
    Route::prefix('mahasiswa')->middleware(['roleAs:mahasiswa'])->group(function () {
        Route::get('/dashboard', [HomeController::class, 'mahasiswa']);

        Route::get('penilaian', [TestController::class, 'index'])->name('mahasiswa.penilaian');
        Route::get('penilaian/create/{user}', [TestController::class, 'create'])->name('mahasiswa.penilaian.create');
        Route::post('penilaian/store', [TestController::class, 'store'])->name('mahasiswa.penilaian.store');

        // Result Penilaian
        Route::get('hasil_penilaian', [ResultTestController::class, 'index'])->name('mahasiswa.hasil_penilaian');
        Route::get('hasil_penilaian/{result}', [ResultTestController::class, 'show'])->name('mahasiswa.hasil_penilaian.show');
        Route::delete('/hasil_penilaian_destroy/{result_id}', [ResultTestController::class, 'destroy'])->name('mahasiswa.hasil_penilaian.destroy');

        //Tabel Jadwal Perkuliahan
        Route::get('jadwal_perkuliahan', [JadwalPerkuliahanController::class, 'frontendIndex'])->name('mahasiswa.jadwal_perkuliahan');

        // Peminjaman Prasarana Controller
        Route::get('peminjaman/prasarana', [PeminjamanPrasaranaController::class, 'index'])->name('mahasiswa.peminjaman.prasarana.index');
        Route::get('peminjaman/prasarana/create', [PeminjamanPrasaranaController::class, 'create'])->name('mahasiswa.peminjaman.prasarana.create');
        Route::post('peminjaman/prasarana/store', [PeminjamanPrasaranaController::class, 'store'])->name('mahasiswa.peminjaman.prasarana.store');

        Route::get('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'show'])->name('peminjaman.prasarana.show');
        Route::get('peminjaman/prasarana/{peminjaman}/edit', [PeminjamanPrasaranaController::class, 'edit'])->name('mahasiswa.peminjaman.prasarana.edit');
        Route::put('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'update'])->name('mahasiswa.peminjaman.prasarana.update');
        Route::delete('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'destroy'])->name('mahasiswa.peminjaman.prasarana.destroy');

        // Route untuk melihat detail ruangan
        Route::get('/ruang/{id}', [RuangController::class, 'show'])->name('ruang.show');

        Route::get('/peminjaman/create/{ruangId}/{tanggal}/{selectedSlot?}', [PeminjamanPrasaranaController::class, 'createWithAutoData'])->name('peminjaman.create.auto');

        // Peminjaman Sarana Controller
        Route::get('peminjaman/sarana', [PeminjamanSaranaController::class, 'index'])->name('mahasiswa.peminjaman.sarana.index');
        Route::get('peminjaman/sarana/show', [PeminjamanSaranaController::class, 'show'])->name('mahasiswa.peminjaman.sarana.show');
        Route::get('peminjaman/sarana/create', [PeminjamanSaranaController::class, 'create'])->name('mahasiswa.peminjaman.sarana.create');
        Route::post('peminjaman/sarana', [PeminjamanSaranaController::class, 'store'])->name('mahasiswa.peminjaman.sarana.store');
    });

    // Dosen
    Route::prefix('dosen')->middleware(['roleAs:dosen'])->group(function () {
        Route::get('/dashboard', [HomeController::class, 'dosen']);

        Route::get('jadwal', [DosenJadwalController::class, 'index'])
        ->name('dosen.jadwal.index');
        Route::put('jadwal/{id}/kehadiran', [DosenJadwalController::class, 'updateKehadiran'])
        ->name('dosen.jadwal.update-kehadiran');

        // Saran
        Route::resource('saran-dosen', SaranController::class)
        ->only(['index', 'create', 'store', 'show']);

        // Pengaduan
        Route::resource('pengaduan-dosen', PengaduanController::class)
        ->only(['index', 'create', 'store', 'show']);

        // Notifikasi
        Route::get('notifikasi', [NotificationController::class, 'index'])
        ->name('dosen.notifikasi.index');

        Route::get('penilaian', [TestController::class, 'index'])->name('dosen.penilaian');
        Route::get('penilaian/create/{user}', [TestController::class, 'create'])->name('dosen.penilaian.create');
        Route::post('penilaian/store', [TestController::class, 'store'])->name('dosen.penilaian.store');

        // Result Penilaian
        Route::get('hasil_penilaian', [ResultTestController::class, 'index'])->name('dosen.hasil_penilaian');
        Route::get('hasil_penilaian/{result}', [ResultTestController::class, 'show'])->name('dosen.hasil_penilaian.show');
        Route::delete('/hasil_penilaian_destroy/{result_id}', [ResultTestController::class, 'destroy'])->name('dosen.hasil_penilaian.destroy');

        //Tabel Jadwal Perkuliahan
        Route::get('jadwal_perkuliahan_dosen', [JadwalPerkuliahanController::class, 'frontendIndex'])->name('dosen.jadwal_perkuliahan');

        // Peminjaman Prasarana Controller
        Route::get('peminjaman/prasarana', [PeminjamanPrasaranaController::class, 'index'])->name('dosen.peminjaman.prasarana.index');
        Route::get('peminjaman/prasarana/create', [PeminjamanPrasaranaController::class, 'create'])->name('dosen.peminjaman.prasarana.create');
        Route::post('peminjaman/prasarana/store', [PeminjamanPrasaranaController::class, 'store'])->name('dosen.peminjaman.prasarana.store');

        Route::get('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'show'])->name('peminjaman.prasarana.show');
        Route::get('peminjaman/prasarana/{peminjaman}/edit', [PeminjamanPrasaranaController::class, 'edit'])->name('dosen.peminjaman.prasarana.edit');
        Route::put('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'update'])->name('dosen.peminjaman.prasarana.update');
        Route::delete('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'destroy'])->name('dosen.peminjaman.prasarana.destroy');

        // Route untuk melihat detail ruangan
        Route::get('/ruang/{id}', [RuangController::class, 'show'])->name('ruang.show');

        Route::get('/peminjaman/create/{ruangId}/{tanggal}/{selectedSlot?}', [PeminjamanPrasaranaController::class, 'createWithAutoData'])->name('dosen.peminjaman.create.auto');

        // Peminjaman Sarana Controller
        Route::get('peminjaman/sarana', [PeminjamanSaranaController::class, 'index'])->name('dosen.peminjaman.sarana.index');
        Route::get('peminjaman/sarana/show', [PeminjamanSaranaController::class, 'show'])->name('dosen.peminjaman.sarana.show');
        Route::get('peminjaman/sarana/create', [PeminjamanSaranaController::class, 'create'])->name('dosen.peminjaman.sarana.create');
        Route::post('peminjaman/sarana', [PeminjamanSaranaController::class, 'store'])->name('dosen.peminjaman.sarana.store');
    });

    // Staf
    Route::prefix('staf')->middleware(['roleAs:staf'])->group(function () {
        Route::get('/dashboard', [HomeController::class, 'staf']);

        Route::get('penilaian', [TestController::class, 'index'])->name('staf.penilaian');
        Route::get('penilaian/create/{user}', [TestController::class, 'create'])->name('staf.penilaian.create');
        Route::post('penilaian/store', [TestController::class, 'store'])->name('staf.penilaian.store');

        // Result Penilaian
        Route::get('hasil_penilaian', [ResultTestController::class, 'index'])->name('staf.hasil_penilaian');
        Route::get('hasil_penilaian/{result}', [ResultTestController::class, 'show'])->name('staf.hasil_penilaian.show');
        Route::delete('/hasil_penilaian_destroy/{result_id}', [ResultTestController::class, 'destroy'])->name('staf.hasil_penilaian.destroy');

        //Tabel Jadwal Perkuliahan
        Route::get('jadwal_perkuliahan_staf', [JadwalPerkuliahanController::class, 'frontendIndex'])->name('staf.jadwal_perkuliahan');

        // Peminjaman Prasarana Controller
        Route::get('peminjaman/prasarana', [PeminjamanPrasaranaController::class, 'index'])->name('staf.peminjaman.prasarana.index');
        Route::get('peminjaman/prasarana/create', [PeminjamanPrasaranaController::class, 'create'])->name('staf.peminjaman.prasarana.create');
        Route::post('peminjaman/prasarana/store', [PeminjamanPrasaranaController::class, 'store'])->name('staf.peminjaman.prasarana.store');

        Route::get('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'show'])->name('peminjaman.prasarana.show');
        Route::get('peminjaman/prasarana/{peminjaman}/edit', [PeminjamanPrasaranaController::class, 'edit'])->name('staf.peminjaman.prasarana.edit');
        Route::put('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'update'])->name('staf.peminjaman.prasarana.update');
        Route::delete('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'destroy'])->name('staf.peminjaman.prasarana.destroy');

        // Route untuk melihat detail ruangan
        Route::get('/ruang/{id}', [RuangController::class, 'show'])->name('ruang.show');

        Route::get('/peminjaman/create/{ruangId}/{tanggal}/{selectedSlot?}', [PeminjamanPrasaranaController::class, 'createWithAutoData'])->name('staf.peminjaman.create.auto');

        // Peminjaman Sarana Controller
        Route::get('peminjaman/sarana', [PeminjamanSaranaController::class, 'index'])->name('staf.peminjaman.sarana.index');
        Route::get('peminjaman/sarana/show', [PeminjamanSaranaController::class, 'show'])->name('staf.peminjaman.sarana.show');
        Route::get('peminjaman/sarana/create', [PeminjamanSaranaController::class, 'create'])->name('staf.peminjaman.sarana.create');
        Route::post('peminjaman/sarana', [PeminjamanSaranaController::class, 'store'])->name('staf.peminjaman.sarana.store');
    });

    // BAAK
    Route::prefix('baak')->middleware(['roleAs:baak'])->group(function () {
        Route::get('/dashboard', [HomeController::class, 'baak']);

        Route::get('penilaian', [TestController::class, 'index_baak'])->name('baak.penilaian');
        Route::get('penilaian/create/{user}', [TestController::class, 'create_baak'])->name('baak.penilaian.create');
        Route::post('penilaian/store', [TestController::class, 'store_baak'])->name('baak.penilaian.store');

        // Result Penilaian
        Route::get('hasil_penilaian', [ResultTestController::class, 'index_baak'])->name('baak.hasil_penilaian');
        Route::get('hasil_penilaian/{result}', [ResultTestController::class, 'show_baak'])->name('baak.hasil_penilaian.show');
        Route::delete('/hasil_penilaian_destroy/{result_id}', [ResultTestController::class, 'destroy_baak'])->name('mahasiswa.hasil_penilaian.destroy');

        //Tabel Jadwal Perkuliahan
        Route::get('jadwal_perkuliahan_baak', [JadwalPerkuliahanController::class, 'frontendIndex'])->name('baak.jadwal_perkuliahan');
        Route::resource('jadwal', JadwalPerkuliahanController::class);


        // Notifikasi
        Route::get('notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');
        Route::post('notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.mark-as-read');
        Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.mark-all-read');

        Route::put('peminjaman/prasarana/{id}/verifikasi', [PeminjamanPrasaranaController::class,
        'updateVerifikasi'])
        ->name('baak.peminjaman.prasarana.verifikasi');

        Route::put('peminjaman/prasarana/{id}/selesai', [PeminjamanPrasaranaController::class,
        'markAsSelesai'])
        ->name('baak.peminjaman.prasarana.selesai');

        // Laporan
        Route::get('peminjaman/laporan', [PeminjamanPrasaranaController::class, 'laporan'])
        ->name('baak.peminjaman.laporan');

        Route::get('peminjaman/export', [PeminjamanPrasaranaController::class, 'exportLaporan'])
        ->name('baak.peminjaman.export');

        // Jadwal Perkuliahan
        Route::resource('jadwal', JadwalPerkuliahanController::class);

        // Saran/Masukan
        Route::resource('saran', SaranController::class)
        ->except(['edit', 'update', 'destroy']);

        Route::put('saran/{id}/respon', [SaranController::class, 'updateRespon'])
        ->name('baak.saran.respon');

        // Pengaduan
        Route::resource('pengaduan', PengaduanController::class)
        ->except(['edit', 'update', 'destroy']);

        Route::put('pengaduan/{id}/status', [PengaduanController::class, 'updateStatus'])
        ->name('baak.pengaduan.status');

        // Notifikasi
        Route::get('notifikasi', [NotificationController::class, 'index'])
        ->name('baak.notifikasi.index');

        Route::post('notifikasi/mark-all-read', [NotificationController::class, 'markAllAsRead'])
        ->name('baak.notifikasi.mark-all-read');

        Route::get('peminjaman/prasarana', [PeminjamanPrasaranaController::class, 'index'])->name('baak.peminjaman.prasarana.index');
        Route::get('peminjaman/prasarana/create', [PeminjamanPrasaranaController::class, 'create'])->name('baak.peminjaman.prasarana.create');
        Route::post('peminjaman/prasarana/store', [PeminjamanPrasaranaController::class, 'store'])->name('baak.peminjaman.prasarana.store');
        Route::get('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'show'])->name('baak.peminjaman.prasarana.show');
        Route::get('peminjaman/prasarana/{peminjaman}/edit', [PeminjamanPrasaranaController::class, 'edit'])->name('baak.peminjaman.prasarana.edit');
        Route::put('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'update'])->name('baak.peminjaman.prasarana.update');
        Route::delete('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'destroy'])->name('baak.peminjaman.prasarana.destroy');

        Route::get('/peminjaman/create/{ruangId}/{tanggal}/{selectedSlot?}', [PeminjamanPrasaranaController::class, 'createWithAutoData'])->name('baak.peminjaman.create.auto');

        // Peminjaman Sarana Controller
        Route::get('peminjaman/sarana', [PeminjamanSaranaController::class, 'index'])->name('baak.peminjaman.sarana.index');
        Route::get('peminjaman/sarana/{peminjaman}', [PeminjamanSaranaController::class, 'show'])->name('baak.peminjaman.sarana.show');
        Route::get('peminjaman/sarana/create', [PeminjamanSaranaController::class, 'create'])->name('baak.peminjaman.sarana.create');
        Route::post('peminjaman/sarana', [PeminjamanSaranaController::class, 'store'])->name('baak.peminjaman.sarana.store');
        Route::put('/peminjaman-sarana/{id}/verifikasi', [PeminjamanSaranaController::class, 'verifikasi'])->name('baak.peminjaman.sarana.verifikasi');
        Route::put('/peminjaman-prasarana/{id}/selesai', [PeminjamanPrasaranaController::class, 'markAsSelesai'])->name('baak.peminjaman.sarana.selesai');

        Route::put('/peminjaman-prasarana/{id}/verifikasi', [PeminjamanPrasaranaController::class, 'updateVerifikasi'])->name('baak.peminjaman.prasarana.verifikasi');
        Route::resource('/peminjaman-prasarana', PeminjamanPrasaranaController::class);

        Route::put('/peminjaman-sarana/{id}/selesai', [PeminjamanSaranaController::class, 'markAsComplete'])->name('baak.peminjaman.sarana.selesai');

        // Peminjaman Prasarana Cetak PDF Excel
        Route::get('/baak/peminjaman/prasarana/export', [PeminjamanPrasaranaController::class, 'exportLaporan'])
        ->name('baak.peminjaman.prasarana.export');

        // Peminjaman Sarana Cetak PDF Excell
        Route::get('/baak/peminjaman/sarana/export', [PeminjamanSaranaController::class, 'exportLaporan'])
        ->name('baak.peminjaman.sarana.export');
    });

    // Admin
    Route::prefix('admin')->middleware(['roleAs:admin'])->group(function () {
        Route::get('/dashboard', [HomeController::class, 'admin']);

        Route::resource('kategori', KategoriSaranaController::class);
        Route::resource('jenis_sarana', JenisSaranaController::class);

        // Kampus Controller
        Route::get('kampus', [KampusController::class, 'index'])->name('kampus.index');
        Route::get('kampus/create', [KampusController::class, 'create'])->name('kampus.create');
        Route::post('kampus', [KampusController::class, 'store'])->name('kampus.store');
        Route::get('kampus/{kampus}', [KampusController::class, 'show'])->name('kampus.show');
        Route::get('kampus/{kampus}/edit', [KampusController::class, 'edit'])->name('kampus.edit');
        Route::put('kampus/{kampus}', [KampusController::class, 'update'])->name('kampus.update');
        Route::delete('kampus/{kampus}', [KampusController::class, 'destroy'])->name('kampus.destroy');

        // Gedung Controller
        Route::get('gedung', [GedungController::class, 'index'])->name('gedung.index');
        Route::get('gedung/create', [GedungController::class, 'create'])->name('gedung.create');
        Route::post('gedung', [GedungController::class, 'store'])->name('gedung.store');
        Route::get('gedung/{gedung}', [GedungController::class, 'show'])->name('gedung.show');
        Route::get('gedung/{gedung}/edit', [GedungController::class, 'edit'])->name('gedung.edit');
        Route::put('gedung/{gedung}', [GedungController::class, 'update'])->name('gedung.update');
        Route::delete('gedung/{gedung}', [GedungController::class, 'destroy'])->name('gedung.destroy');

        // Ruang Controller
        Route::get('ruang', [RuangController::class, 'index'])->name('ruang.index');
        Route::get('ruang/create', [RuangController::class, 'create'])->name('ruang.create');
        Route::post('ruang', [RuangController::class, 'store'])->name('ruang.store');
        Route::get('ruang/{ruang}', [RuangController::class, 'show'])->name('ruang.show');
        Route::get('ruang/{ruang}/edit', [RuangController::class, 'edit'])->name('ruang.edit');
        Route::put('ruang/{ruang}', [RuangController::class, 'update'])->name('ruang.update');
        Route::delete('ruang/{ruang}', [RuangController::class, 'destroy'])->name('ruang.destroy');
        Route::get('/export-ruang', [RuangController::class, 'export'])->name('ruang.export');

        // Sarana Controller
        Route::get('sarana', [SaranaController::class, 'index'])->name('sarana.index');
        Route::get('sarana/create', [SaranaController::class, 'create'])->name('sarana.create');
        Route::post('sarana', [SaranaController::class, 'store'])->name('sarana.store');
        Route::get('sarana/{sarana}/edit', [SaranaController::class, 'edit'])->name('sarana.edit');
        Route::put('sarana/{sarana}', [SaranaController::class, 'update'])->name('sarana.update');
        Route::delete('sarana/{sarana}', [SaranaController::class, 'destroy'])->name('sarana.destroy');
        Route::get('/sarana/export', [SaranaController::class, 'export'])->name('sarana.export');
        Route::get('/qr-code/manager', [SaranaQrCodeController::class, 'qrManager'])->name('sarana.qr.manager');
        Route::get('/{id}/qr-code', [SaranaQrCodeController::class, 'generate'])->name('sarana.qr.generate');
        Route::get('/print-qr', [SaranaQrCodeController::class, 'print'])->name('sarana.qr.print');
        Route::get('/{id}/detail', [SaranaQrCodeController::class, 'showDetail'])->name('sarana.detail');
        Route::get('/scan', [SaranaQrCodeController::class, 'scan'])->name('sarana.scan');
        Route::post('/handle-scan', [SaranaQrCodeController::class, 'handleScan'])->name('sarana.qr.handleScan');

        // Prasarana Controller
        Route::get('prasarana', [PrasaranaController::class, 'index'])->name('admin.prasarana.index');
        Route::get('prasarana/create', [PrasaranaController::class, 'create'])->name('admin.prasarana.create');
        Route::post('prasarana', [PrasaranaController::class, 'store'])->name('padmin.rasarana.store');
        Route::get('prasarana/{prasarana}', [PrasaranaController::class, 'show'])->name('admin.prasarana.show');
        Route::get('prasarana/{prasarana}/edit', [PrasaranaController::class, 'edit'])->name('admin.prasarana.edit');
        Route::put('prasarana/{prasarana}', [PrasaranaController::class, 'update'])->name('admin.prasarana.update');
        Route::delete('prasarana/{prasarana}', [PrasaranaController::class, 'destroy'])->name('admin.prasarana.destroy');

        // Peminjaman Sarana Controller
        Route::get('peminjaman/sarana', [PeminjamanSaranaController::class, 'index'])->name('peminjaman.sarana.index');
        Route::get('peminjaman/sarana/create', [PeminjamanSaranaController::class, 'create'])->name('admin.peminjaman.sarana.create');
        Route::post('peminjaman/sarana', [PeminjamanSaranaController::class, 'store'])->name('peminjaman.sarana.store');
        Route::get('peminjaman/sarana/{peminjaman}', [PeminjamanSaranaController::class, 'show'])->name('peminjaman.sarana.show');
        Route::get('peminjaman/sarana/{peminjaman}/edit', [PeminjamanSaranaController::class, 'edit'])->name('peminjaman.sarana.edit');
        Route::put('peminjaman/sarana/{peminjaman}', [PeminjamanSaranaController::class, 'update'])->name('peminjaman.sarana.update');
        Route::delete('peminjaman/sarana/{peminjaman}', [PeminjamanSaranaController::class, 'destroy'])->name('peminjaman.sarana.destroy');

        // Peminjaman Prasarana Controller
        Route::get('peminjaman/prasarana', [PeminjamanPrasaranaController::class, 'index'])->name('admin.peminjaman.prasarana.index');
        Route::get('peminjaman/prasarana/create', [PeminjamanPrasaranaController::class, 'create'])->name('admin.peminjaman.prasarana.create');
        Route::post('peminjaman/prasarana', [PeminjamanPrasaranaController::class, 'store'])->name('admin.peminjaman.prasarana.store');
        Route::get('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'show'])->name('admin.peminjaman.prasarana.show');
        Route::get('peminjaman/prasarana/{peminjaman}/edit', [PeminjamanPrasaranaController::class, 'edit'])->name('admin.peminjaman.prasarana.edit');
        Route::put('peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'update'])->name('admin.peminjaman.prasarana.update');
        Route::delete('admin.peminjaman/prasarana/{peminjaman}', [PeminjamanPrasaranaController::class, 'destroy'])->name('admin.peminjaman.prasarana.destroy');

        Route::get('/peminjaman/{id}/selesai', [PeminjamanPrasaranaController::class, 'markAsCompleted'])
            ->name('admin.peminjaman.selesai')
            ->middleware('auth');

        // User Controller
        Route::get('user', [UserController::class, 'index'])->name('user.index');
        Route::get('user/create', [UserController::class, 'create'])->name('user.create');
        Route::post('user', [UserController::class, 'store'])->name('user.store');
        Route::get('user/{user}', [UserController::class, 'show'])->name('user.show');
        Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('user/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
        Route::patch('user/{user}/status', [UserController::class, 'updateStatus'])->name('user.updateStatus');

        // Tahun Akademik
        Route::get('periode', [PeriodeController::class, 'index'])->name('periode.index');
        Route::get('periode/create', [PeriodeController::class, 'create'])->name('periode.create');
        Route::post('periode', [PeriodeController::class, 'store'])->name('periode.store');
        Route::get('periode/{periode}/edit', [PeriodeController::class, 'edit'])->name('periode.edit');
        Route::put('periode/{periode}', [PeriodeController::class, 'update'])->name('periode.update');
        Route::delete('periode/{periode}', [PeriodeController::class, 'destroy'])->name('periode.destroy');

        // =========================================== Data Pertanyaan ==================================
        // Categories
        Route::resource('category', CategoryController::class)->except(['show']);

        // Questions
        Route::get('pertanyaan/{category}', [QuestionController::class, 'index'])->name('admin.pertanyaan');
        Route::get('pertanyaan/create/{category}', [QuestionController::class, 'create'])->name('admin.pertanyaan.create');
        Route::post('pertanyaan', [QuestionController::class, 'store'])->name('admin.pertanyaan.store');
        Route::get('pertanyaan/{category}/{question}/edit', [QuestionController::class, 'edit'])->name('admin.pertanyaan.edit');
        Route::put('pertanyaan/{question}', [QuestionController::class, 'update'])->name('admin.pertanyaan.update');
        Route::delete('pertanyaan/{category}/{question}', [QuestionController::class, 'destroy'])->name('admin.pertanyaan.destroy');

        // Options
        Route::get('jawaban_pertanyaan/{category}/{question}', [OptionController::class, 'index_pertanyaan'])->name('admin.jawaban_pertanyaan');
        Route::get('jawaban_pertanyaan/create/{category}/{question}', [OptionController::class, 'create_pertanyaan'])->name('admin.jawaban_pertanyaan.create');
        Route::post('jawaban_pertanyaan', [OptionController::class, 'store'])->name('admin.jawaban_pertanyaan.store');
        Route::get('jawaban_pertanyaan/{category}/{option}/edit', [OptionController::class, 'edit_pertanyaan'])->name('admin.jawaban_pertanyaan.edit');
        Route::put('jawaban_pertanyaan/{option}', [OptionController::class, 'update_pertanyaan'])->name('admin.jawaban_pertanyaan.update');
        Route::delete('jawaban_pertanyaan/{category}/{option}', [OptionController::class, 'destroy_pertanyaan'])->name('admin.jawaban_pertanyaan.destroy');

        // Hasil Penilaian
        Route::get('hasil_penilaian', [ResultTestController::class, 'index'])->name('admin.hasil_penilaian');
        Route::get('hasil_penilaian/{result}', [ResultController::class, 'show'])->name('admin.hasil_penilaian.show');
        Route::delete('hasil_penilaian/{id}', [ResultController::class, 'destroy'])->name('admin.hasil_penilaian.destroy');
        Route::get('/admin/generate_report', [ResultController::class, 'generateReport'])->name('admin.generate_report');

        // Penilaian oleh User
        Route::get('penilaian', [TestController::class, 'index'])->name('user.penilaian');
        Route::get('penilaian/create/{user}', [TestController::class, 'create'])->name('user.penilaian.create');
        Route::post('penilaian/store', [TestController::class, 'store'])->name('user.penilaian.store');

        Route::get('analisis-kepuasan', [AnalysisController::class, 'analyzeResults'])->name('analysis.analyze');
        Route::get('analisis-kepuasan/report', [AnalysisController::class, 'generatePDFReport'])->name('analysis.report');

        // Menampilkan daftar ruangan untuk inventarisir
        Route::get('/inventarisir/ruangan', [InventarisirController::class, 'listRuangan'])->name('inventarisir.ruangan');
        // Inventarisir
        Route::get('/inventarisir/{ruang_id}', [InventarisirController::class, 'index'])->name('inventarisir.index');
        Route::post('/inventarisir', [InventarisirController::class, 'store'])->name('inventarisir.store');
        Route::delete('/inventarisir/{id}', [InventarisirController::class, 'destroy'])->name('inventarisir.destroy');
        Route::get('/inventarisir-sarana/report', [InventarisirController::class, 'report'])->name('inventarisir.report');
        Route::get('/inventarisir/report/export', [InventarisirController::class,
        'exportPdf'])->name('inventarisir.report.pdf');


        Route::prefix('sapras-maintenance')->group(function () {
            Route::get('/', [PerbaikanController::class, 'index'])->name('sapras.maintenance');
            Route::post('/repair/{id}', [PerbaikanController::class, 'repair'])->name('sapras.repair');
            Route::post('/discard/{id}', [PerbaikanController::class, 'discard'])->name('sapras.discard');
            Route::post('/complete/{id}', [PerbaikanController::class, 'completeRepair'])->name('sapras.complete');
        });

        Route::get('/sapras-hilang', [HilangController::class, 'index'])->name('sapras.hilang');
        Route::resource('hilang', HilangController::class);

        Route::get('/sapras-tidak-dapat-digunakan', [TidakDigunakanController::class, 'index'])->name('sapras.tidak.digunakan');

        // Route untuk Barang Tidak Digunakan
        Route::prefix('tidak-digunakan')->group(function () {
            Route::get('/', [TidakDigunakanController::class, 'index'])->name('tidak_digunakan.index');
            Route::get('/create', [TidakDigunakanController::class, 'create'])->name('tidak_digunakan.create');
            Route::post('/', [TidakDigunakanController::class, 'store'])->name('tidak_digunakan.store');
            Route::get('/{tidakDigunakan}/edit', [TidakDigunakanController::class, 'edit'])->name('tidak_digunakan.edit');
            Route::put('/{tidakDigunakan}', [TidakDigunakanController::class, 'update'])->name('tidak_digunakan.update');
            Route::delete('/{tidakDigunakan}', [TidakDigunakanController::class, 'destroy'])->name('tidak_digunakan.destroy');
        });


        // Laporan Sarana
        Route::get('/laporan-sarana', [LaporanController::class, 'saranaIndex'])->name('admin.laporan.sarana');
        Route::post('/laporan-sarana/export', [LaporanController::class,
        'exportSarana'])->name('admin.laporan.sarana.export');

        // Laporan Prasarana
        Route::get('/laporan-prasarana', [LaporanController::class, 'prasaranaIndex'])->name('admin.laporan.prasarana');
        Route::post('/laporan-prasarana/export', [LaporanController::class,
        'exportPrasarana'])->name('admin.laporan.prasarana.export');

    });
});
