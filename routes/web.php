<?php

use App\Http\Controllers\GuruController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengumumanSekolahController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\BuktiPendaftaranController;
use App\Http\Controllers\Admin\BeritaController;
use App\Models\Berita;
use App\Http\Controllers\BeritaPublikController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\AgendaPublikController;
use App\Http\Controllers\Admin\PrestasiController;
use App\Http\Controllers\PrestasiPublikController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\KegiatanPublikController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\GaleriPublikController;
/*

|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    $beritas = Berita::where('status', true)
        ->whereNotNull('tanggal_publikasi')
        ->orderByDesc('tanggal_publikasi')
        ->take(6)
        ->get();

    return view('welcome', compact('beritas'));
});

// DAFTAR SEMUA BERITA PUBLIK
Route::get('/berita', [BeritaPublikController::class, 'index'])
    ->name('berita.index');
// DETAIL BERITA PUBLIK
Route::get('/berita/{slug}', [BeritaPublikController::class, 'show'])
    ->name('berita.show');
// DAFTAR AGENDA SEKOLAH PUBLIK
Route::get('/agenda', [AgendaPublikController::class, 'index'])
    ->name('agenda.index');
// DETAIL AGENDA SEKOLAH PUBLIK
Route::get('/agenda/{slug}', [AgendaPublikController::class, 'show'])
    ->name('agenda.show');
Auth::routes();
// DAFTAR PRESTASI SISWA PUBLIK
Route::get('/prestasi', [PrestasiPublikController::class, 'index'])
    ->name('prestasi.index');
// DETAIL PRESTASI SISWA PUBLIK
Route::get('/prestasi/{slug}', [PrestasiPublikController::class, 'show'])
    ->name('prestasi.show');
// DAFTAR KEGIATAN SEKOLAH PUBLIK
Route::get('/kegiatan', [KegiatanPublikController::class, 'index'])
    ->name('kegiatan.index');
// DETAIL KEGIATAN SEKOLAH PUBLIK
Route::get('/kegiatan/{slug}', [KegiatanPublikController::class, 'show'])
    ->name('kegiatan.show');
// Galeri Sekolah Publik
Route::get('/galeri', [GaleriPublikController::class, 'index'])
    ->name('galeri.index');
Route::get('/galeri/{slug}', [GaleriPublikController::class, 'show'])
    ->name('galeri.show');



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::group(['middleware' => 'auth'], function () {
    Route::get('/profile', [UserController::class, 'edit'])->name('profile');
    Route::put('/update-profile', [UserController::class, 'update'])->name('update.profile');
    Route::get('/edit-password', [UserController::class, 'editPassword'])->name('ubah-password');
    Route::patch('/update-password', [UserController::class, 'updatePassword'])->name('update-password');
});

Route::group(['middleware' => ['auth', 'checkRole:guru']], function () {
    Route::get('/guru/dashboard', [HomeController::class, 'guru'])->name('guru.dashboard');
    Route::resource('materi', MateriController::class);
    Route::resource('tugas', TugasController::class);
    Route::get('/jawaban-download/{id}', [TugasController::class, 'downloadJawaban'])->name('guru.jawaban.download');
});
Route::group(['middleware' => ['auth', 'checkRole:siswa']], function () {
    Route::get('/siswa/dashboard', [HomeController::class, 'siswa'])->name('siswa.dashboard');
    Route::get('/siswa/materi', [MateriController::class, 'siswa'])->name('siswa.materi');
    Route::get('/materi-download/{id}', [MateriController::class, 'download'])->name('siswa.materi.download');
    Route::get('/siswa/tugas', [TugasController::class, 'siswa'])->name('siswa.tugas');
    Route::get('/tugas-download/{id}', [TugasController::class, 'download'])->name('siswa.tugas.download');
    Route::post('/kirim-jawaban', [TugasController::class, 'kirimJawaban'])->name('kirim-jawaban');
});
Route::group(['middleware' => ['auth', 'checkRole:orangtua']], function () {
    Route::get('/orangtua/dashboard', [HomeController::class, 'orangtua'])->name('orangtua.dashboard');
    Route::get('/orangtua/tugas/siswa', [TugasController::class, 'orangtua'])->name('orangtua.tugas.siswa');
});
Route::group(['middleware' => ['auth', 'checkRole:admin']], function () {
    Route::get('/admin/dashboard', [HomeController::class, 'admin'])->name('admin.dashboard');

    // Menu Admin Prestasi Siswa
    Route::resource('admin/prestasi', PrestasiController::class)
        ->parameters(['prestasi' => 'prestasi'])
        ->names('admin.prestasi');

    Route::get('/admin/pendaftaran/{id}', [AdminPendaftaranController::class, 'show'])
        ->name('admin.pendaftaran.show');

    Route::put('/admin/pendaftaran/{id}/status', [AdminPendaftaranController::class, 'updateStatus'])
        ->name('admin.pendaftaran.updateStatus');


    // Menu Admin Berita dan Pengumuman
    Route::resource('admin/berita', BeritaController::class)
        ->parameters(['berita' => 'berita'])
        ->names('admin.berita');

    Route::resource('admin/agenda', AgendaController::class)
        ->parameters(['agenda' => 'agenda'])
        ->names('admin.agenda');

    // Menu Admin Kegiatan Sekolah
    Route::resource('admin/kegiatan', KegiatanController::class)
        ->parameters(['kegiatan' => 'kegiatan'])
        ->names('admin.kegiatan');

    Route::resource('admin/galeri', GaleriController::class)
    ->parameters(['galeri' => 'galeri'])
    ->names('admin.galeri');

    

    Route::resource('jurusan', JurusanController::class);
    Route::resource('mapel', MapelController::class);
    Route::resource('guru', GuruController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('user', UserController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::resource('pengumuman-sekolah', PengumumanSekolahController::class);
    Route::resource('pengaturan', PengaturanController::class);


    // Menu Admin PPDB
    Route::get('/admin/pendaftaran', [AdminPendaftaranController::class, 'index'])
        ->name('admin.pendaftaran.index');
});


Route::get('/profil', function () {
    return view('profil');
})->name('profil');

Route::get('/ppdb', function () {
    return view('ppdb');
})->name('ppdb');

// Formulir pendaftaran PPDB
Route::get('/ppdb/daftar', [App\Http\Controllers\PendaftaranController::class, 'create'])
    ->name('ppdb.daftar');

// Proses penyimpanan pendaftaran
Route::post('/ppdb/daftar', [App\Http\Controllers\PendaftaranController::class, 'store'])
    ->name('ppdb.simpan');

// Cek Status PPDB (Publik)
Route::get('/cek-status', [CekStatusController::class, 'index'])
    ->name('cek-status.index');

Route::post('/cek-status', [CekStatusController::class, 'cari'])
    ->name('cek-status.cari');

Route::get('/ppdb/bukti/{token}', [BuktiPendaftaranController::class, 'cetak'])
    ->name('ppdb.bukti');
