<?php

use App\Http\Controllers\KontenController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AlbumController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RaportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\EditPasswordController;
use App\Http\Controllers\JadwalGuruController;
use App\Http\Controllers\KalenderAkademikController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\UserMoodleApi;
use App\Http\Controllers\RekapAbsensiGuruController;
use App\Http\Controllers\DashboardGuruController;

use App\Models\Absensi;
use App\Models\Akademik;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NilaiTugasController;
use App\Http\Controllers\NilaiSikapController;
use App\Http\Controllers\RapotController;
use App\Http\Controllers\KerjaSamaController;
use App\Http\Controllers\AbsenGuruController;
// use App\Http\Controllers\UserController;
// use App\Models\Absensi;
// use App\Models\Akademik;
use App\Models\Kerjasama;
// use App\Http\Controllers\KerjaSamaController;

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

Route::post('/api/request-dd', function (Request $request) {
    $request->validate([
        'alamat.jalan' => 'required'
    ]);
    return dd($request->input('alamat'));
});
Route::get('/api/tes', function (Request $request) {
    // return view('test');
});

Route::get('/api/testing', function () {

    return Akademik::all();
});

// ==============[ L O G I N ]===============
Route::get('/', function () {
    if (Auth::check()) {

        $user = Auth::user();

        if ($user->current_role === 'guru') {
            return redirect()->route('dashboard.guru');
        }

        return redirect()->route('dashboard.admin');
    }

    return redirect()->route('login');
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticating'])->name('login.process');
    Route::get('/forgot-password', [LoginController::class, 'forgotPassword'])->name('forgot.password');
Route::post('/forgot-password', [LoginController::class, 'submitForgotPassword'])->name('forgot.password.submit');
});

Route::middleware(['auth'])->group(function () {
    // ==============[ L O G O U T ]===============
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::post('/login/setRole', [LoginController::class, 'setRole'])->name('set_role');

    // ==============[ D A S H B O A R D ]===============
    Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard.admin');
    Route::get('/pengajar/dashboard', [DashboardController::class, 'index'])->name('dashboard.guru');

    Route::middleware(['userRole:guru'])->group(function () {
    Route::get('/dashboard-pengajar', [DashboardGuruController::class, 'index'])->name('dashboard.guru');
});
});

    // ==============[ S T A T U S - T A M U ]===============
    Route::match(['post'], '/dashboard/{id}/terima', [DashboardController::class, 'terimaPesan'])->name('dashboard.terimaPesan');
    Route::match(['delete'], '/dashboard/{id}/hapus', [DashboardController::class, 'hapusPesan'])->name('dashboard.hapusPesan');
    // Route::delete('/dashboard/{id}', [DashboardController::class, 'hapusPesan'])->name('dashboard.hapusPesan');

    //edit password
    Route::get('/option/change-password', [EditPasswordController::class, 'index']);
    Route::post('/option/change-password/{user}', [EditPasswordController::class, 'ubah'])->name('option.change-password');
    Route::post('/edit-passwordsiswa/{id}', [EditPasswordController::class, 'ubahpwdsiswa']);
});

Route::middleware(['userRole:guru'])->group(function () {
    Route::get('/guru/jadwal', [JadwalGuruController::class, 'index'])->name('guru.jadwal');
    Route::get('/guru/jadwal-hari-ini', [JadwalGuruController::class, 'hariIni'])->name('guru.jadwal.hariini');

    //input raport
    Route::get('/data-raport', [RaportController::class, 'index']);
    Route::get('/data-raport-input/{id}/{smt}', [RaportController::class, 'input']);
    Route::post('/tambahnilai', [RaportController::class, 'tambahnilai']);
    Route::get('/data-nilai-hapus/{id}', [RaportController::class, 'destroy']);
    Route::post('/data-raport-insert', [RaportController::class, 'store']);
    Route::get('/data-cetak-raport/{smt}/{id}', [RaportController::class, 'cetak']);

    //raport siswa
    Route::post('/data-raport-siswa/{id}', [RaportController::class, 'raportsiswa']);

    //jadwal siswa
    Route::get('/data-jadwal/{id}', [JadwalController::class, 'jadwalsiswa']);
    Route::get('/data-jadwalsiswa/cetak_pdf/{id}', [JadwalController::class, 'cetakjadwalsiswa']);

    Route::get('/data-raport-cetak-siswa/{id}/{smt}', [RaportController::class, 'cetakraportsiswa']);

    //kepsek
    Route::get('/data-guru-lihat', [GuruController::class, 'lihat']);
    Route::get('/data-jadwal-cek', [JadwalController::class, 'lihat']);
    Route::get('/data-jadwal-cekjadwal/{id}', [JadwalController::class, 'cekjadwal']);

});


//==========================================================================================
Route::middleware(['userRole:admin'])->group(function () {
    // Pengumuman
Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/create', [PengumumanController::class, 'create'])->name('pengumuman.create');
Route::post('/pengumuman/store', [PengumumanController::class, 'store'])->name('pengumuman.store');
Route::get('/pengumuman/edit/{id}', [PengumumanController::class, 'edit'])->name('pengumuman.edit');
Route::put('/pengumuman/update/{id}', [PengumumanController::class, 'update'])->name('pengumuman.update');
Route::delete('/pengumuman/delete/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
});

//==========================================================================================
Route::middleware(['userRole:admin'])->group(function () {

    Route::get('/administrasi/users', [UserController::class, 'index'])->name('user_management');
    Route::get('/administrasi/users/create', [UserController::class, 'create']);
    Route::post('/administrasi/users/store', [UserController::class, 'store'])->name('users.store');
    Route::delete('/administrasi/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/administrasi/users/update-role', [UserController::class, 'updateRole'])->name('users.updateRole');
    Route::post('/administrasi/users/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');


    // ==============[ D a t a - K a l e n d e r - A k a d e m i k ]===============
    Route::get('/akademik/kalender/index', [KalenderAkademikController::class, 'index'])->name('calendar.index');
    Route::post('/akademik/kalender', [KalenderAkademikController::class, 'store'])->name('calendar.store');
    Route::patch('/akademik/kalender/update/{id}', [KalenderAkademikController::class, 'update'])->name('calendar.update');
    Route::delete('/akademik/kalender/destroy/{id}', [KalenderAkademikController::class, 'destroy'])->name('calendar.destroy');

    

    //User Moodle
    Route::get('/administrasi/usermoodle', [UserMoodleApi::class, 'fetchApi']);
});
//==========================================================================================

Route::middleware(['auth','userRole:admin,pengajar,guru'])->group(function () {
    // ==============[ D a t a - G u r u ]===============
    Route::get('/administrasi/guru', [GuruController::class, 'index']);
    Route::get('/administrasi/guru-tambah', [GuruController::class, 'create']);
    Route::post('/administrasi/guru-tambah', [GuruController::class, 'store']);
    Route::get('/administrasi/guru-update/{guru}', [GuruController::class, 'edit']);
    Route::put('/administrasi/guru-update/{guru}', [GuruController::class, 'update']);
    Route::get('/administrasi/guru-hapus/{guru}', [GuruController::class, 'destroy']);
    Route::get('/userguru/export', [GuruController::class, 'export']);

    // ==============[ D a t a - S i s w a ]===============
    Route::get('/administrasi/siswa', [SiswaController::class, 'index'])->name('siswa_main');
    Route::get('/administrasi/siswa-tambah', [SiswaController::class, 'create']);
    Route::post('/administrasi/siswa-tambah', [SiswaController::class, 'store']);
    Route::get('/administrasi/siswa-update/{siswa}', [SiswaController::class, 'edit']);
    Route::put('/administrasi/siswa-update/{siswa}', [SiswaController::class, 'update']);
    Route::delete('/administrasi/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    Route::get('/administrasi/siswa/export', [SiswaController::class, 'export'])->name('siswa.export');

    // ==============[ D a t a - M a p e l ]===============
    Route::get('/akademik/mapel', [MapelController::class, 'index'])->name('mapel_main');
    Route::post('/akademik/mapel-tambah', [MapelController::class, 'store']);
    Route::put('/akademik/mapel-update/{mapel}', [MapelController::class, 'update']);
    Route::get('/akademik/mapel-hapus/{mapel}', [MapelController::class, 'destroy']);

    // ==============[ D a t a - K e l a s ]===============
    Route::get('/sarana/kelas', [KelasController::class, 'index'])->name('kelas_main');
    Route::post('/sarana/kelas-tambah', [KelasController::class, 'store'])->name('tambah_kelas');
    Route::put('/sarana/kelas-update/{kelas}', [KelasController::class, 'update'])->name('update_kelas');
    Route::get('/sarana/kelas-hapus/{kelas}', [KelasController::class, 'destroy'])->name('hapus_kelas');

    // ==============[ D a t a - J a d w a l ]===============
    Route::get('/akademik/jadwal-biasa', [JadwalController::class, 'showJadwalAdmin'])->name('jadwal.biasa');
    Route::get('/akademik/jadwal-premium', [JadwalController::class, 'showJadwalPremium'])->name('jadwal.premium');
    Route::get('/akademik/jadwal-kelas/{kelas}', [JadwalController::class, 'jadwalKelas'])->name('jadwal.kelas');
    Route::get('/akademik/jadwal-kelas-premium/{kelas}',[JadwalController::class, 'jadwalKelasPremium'])->name('jadwal.kelas.premium');
    Route::post('/akademik/jadwal-kelas/{kelas}', [JadwalController::class, 'jadwalKelas']);

    Route::put('/akademik/jadwal-update/{detail_jadwal}', [JadwalController::class, 'update']);
    Route::delete('/akademik/jadwal-hapus/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');
    Route::get('/akademik/jadwal/tambah/{kelas}', [JadwalController::class, 'create']) ->name('jadwal.create');
    Route::post('/akademik/jadwal/store', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::post('/akademik/jadwal/store-premium',[JadwalController::class, 'storePremium'])->name('jadwal.store.premium');
    Route::post('/akademik/jadwal-siswa/store',[JadwalController::class, 'storeJadwalSiswa'])->name('jadwal.siswa.store');


    // ==============[ D a t a - R a p o r t ]===============
    Route::get('/akademik/raport-admin', [RaportController::class, 'index']);
    Route::get('/akademik/raport-angkatan/{angkatan}', [RaportController::class, 'showRaportAngkatan']);
    Route::get('/akademik/raport-cetak/{id}/{smt}', [RaportController::class, 'cetakraport']);
    Route::post('/akademik/raport-update/{id_siswa}', [RaportController::class, 'update_nilai_raport']);

    // ==============[ D a t a - A B S E N   S I S W A ]===============
    Route::get('/akademik/absensi', [AbsensiController::class, 'index']);
    Route::get('/akademik/absensi/{akademik}/{kelas}', [AbsensiController::class, 'showKelasAbsensi']);
    Route::post('/akademik/absensi/{akademik}/{kelas}', [AbsensiController::class, 'showKelasAbsensi']);
    Route::post('/api/akademik/absensi-update/{absensi}', [AbsensiController::class, 'apiUpdateAbsensi'])->name('api.update-absensi');
     
     // ==============[ D a t a - K e r j a s a m a ]===============
     Route::get('/mou',[KerjaSamaController::class, 'lihat']);
     Route::get('/add-mou', [KerjaSamaController::class, 'create']);
     Route::post('/add-mou', [KerjaSamaController::class, 'store']);
     Route::get('/edit-mou/{id}', [KerjaSamaController::class, 'edit']);
     Route::put('/edit-mou/{id}', [KerjaSamaController::class, 'update']);
     Route::get('/delete-mou/{kerjasama}', [KerjaSamaController::class, 'destroy']);
     // file
    //  Route::get('/storage/kerjasama/file/{file}', [KerjaSamaController::class, 'viewfile'])->name('viewfile');  


    // ==============[ D a t a - A b s e n s i]===============
    Route::get('/get_kelas', [KelasController::class, 'getKelas']);
    Route::get('/get_siswa', [SiswaController::class, 'getSiswaKelasAbsensi']);
    Route::get('/get_guru', [GuruController::class, 'getGuru']);
    Route::get('/get_gurunames', [GuruController::class, 'getGuruNames']);
    Route::get('/api/events-from-database', [AbsensiController::class, 'getEventsFromDatabase']);
    Route::delete('/api/delete-absensi/{id}', [AbsensiController::class, 'deleteAbsensi']);
    Route::put('/api/update-absensi/{id}', [AbsensiController::class, 'updateAbsensi']);  
    Route::get('/akademik/data-absensi', [AbsensiController::class, 'dataAbsensi'])->name('absensi.data');
    Route::delete('/akademik/data-absensi/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');

});
//======================== G U R U =========================================================
Route::middleware(['userRole:guru,admin'])->group(function () {
    Route::get('/akademik/data-absensi', [AbsensiController::class, 'dataAbsensi'])->name('absensi.data');
    Route::put('/api/update-absensi-guru/{id}', [GuruController::class, 'updateAbsensi']);
});

Route::middleware(['userRole:siswa'])->group(function () {
    Route::get('/akademik/absensi/siswa', [AbsensiController::class, 'showAbsensiSiswa'])->name('absensi.showAbsensiSiswa');
    Route::put('/api/update-absensi-siswa/{id}', [SiswaController::class, 'updateAbsensi']);

});

Route::middleware(['userRole:admin,pengajar'])->group(function () {
    //jadwal pelajaran
    Route::post('/akademik/absensi/store', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::post('/absensi/checkAndFillAbsentData', [AbsensiController::class, 'checkAndFillAbsentData'])->name('absensi.checkAndFillAbsentData');
});

Route::middleware(['userRole:siswa,admin'])->group(function () {
    //jadwal pelajaran
    Route::get('/akademik/jadwal-siswa/{id}', [JadwalController::class, 'jadwalsiswa']);

   


});

Route::middleware(['userRole:admin'])->group(function () {
    Route::get('/akademik/raport-siswa/{jenis_raport}', [RaportController::class, 'show_raport']);
    Route::get('/akademik/jadwal-siswa', [JadwalController::class, 'showJadwalSiswa']);
    Route::get('/akademik/raport/{jenis_nilai}/{siswa}', [RaportController::class, 'show']);
});

//==========================================================================================
    // ==============[ D a f t a r - T a m u ]===============


Route::middleware(['userRole:siswa,guru,admin'])->group(function () {
    Route::get('/api/absensi/{id}', [AbsensiController::class, 'getAbsensiById']);
    Route::get('/api/siswa-by-user/{id_user}', [SiswaController::class, 'getSiswaByUser']);
    Route::get('/api/guru-by-user/{id_user}', [GuruController::class, 'getGuruByUser']);
});

//==========================================================================================
    // ==============[ D a t a  G a l e r i ]===============
Route::resource('galeri/album', AlbumController::class)->names('galeri.album');
Route::resource('galeri/konten', KontenController::class);

//==========================================================================================
    // ==============[ D a t a  N i l a i  T u g a s ]===============
Route::get('/data-nilai', [NilaiTugasController::class, 'index'])->name('data.nilai.index');
Route::get('/data-nilai/create', [NilaiTugasController::class, 'create'])->name('data.nilai.create');
Route::post('/data-nilai-store', [NilaiTugasController::class, 'store'])->name('data.nilai.store');
Route::get('/data-nilai-show/{id}', [NilaiTugasController::class, 'show'])->name('data.nilai.show');
Route::get('/data-nilai-edit/{id}', [NilaiTugasController::class, 'edit'])->name('data.nilai.edit');
Route::put('/data-nilai-update/{id}', [NilaiTugasController::class, 'update'])->name('data.nilai.update');
Route::delete('/data-nilai-delete/{id}', [NilaiTugasController::class, 'destroy'])->name('data.nilai.destroy');

//==========================================================================================
    // ==============[ D a t a  N i l a i  S i k a p ]===============
Route::get('/nilaisikap', [NilaisikapController::class, 'index'])->name('nilaisikap.index');
Route::get('/nilaisikap/create', [NilaisikapController::class, 'create'])->name('nilaisikap.create');
Route::post('/nilaisikap/store', [NilaisikapController::class, 'store'])->name('nilaisikap.store');
Route::get('/nilaisikap/show/{id}', [NilaisikapController::class, 'show'])->name('nilaisikap.show');
Route::get('/nilaisikap/edit/{id}', [NilaisikapController::class, 'edit'])->name('nilaisikap.edit');
Route::put('/nilaisikap/update/{id}', [NilaisikapController::class, 'update'])->name('nilaisikap.update');
Route::delete('/nilaisikap/delete/{id}', [NilaisikapController::class, 'destroy'])->name('nilaisikap.destroy');
Route::get('/nilai-sikap/{id}', [NilaiSikapController::class, 'show'])->name('nilaisikap.show');

// ==============[ D a t a  R A P O T ]===============

// Halaman awal → tampil KELAS
Route::get('/rapor', [RapotController::class, 'index'])->name('rapor.index');
// Klik kelas → tampil siswa
Route::get('/rapor/siswa/{id_kelas}', [RapotController::class, 'siswa'])->name('rapor.siswa');
// Input rapor per siswa
Route::get('/rapor/input/{id_siswa}', [RapotController::class, 'input'])->name('rapor.input');
// Simpan
Route::post('/rapor/store', [RapotController::class, 'store'])->name('rapor.store');
// Cetak PDF
Route::get('/rapor/cetak/{id}', [RapotController::class, 'cetak'])->name('rapor.cetak');
// Optional (kalau masih dipakai)
Route::get('/rapor/{id}', [RapotController::class, 'show'])->name('rapor.show');
Route::get('/rapor/edit/{id}', [RapotController::class, 'edit'])->name('rapor.edit');
Route::put('/rapor/update/{id}', [RapotController::class, 'update'])->name('rapor.update');
Route::delete('/rapor/delete/{id}', [RapotController::class, 'destroy'])->name('rapor.destroy');

// ==============[ S P K ]===============
Route::get('/spk', [App\Http\Controllers\SpkController::class, 'index'])->name('spk.index');


// ==============[ A B S E N  -  G U R U ]===============
Route::middleware(['auth'])->group(function () {

    Route::prefix('absensi-guru')->group(function () {

        Route::get('/', [AbsenGuruController::class, 'index'])
            ->name('absensi.guru');

        Route::post('/store', [AbsenGuruController::class, 'store'])
            ->name('absensi.guru.store');

        Route::put('/update/{id}', [AbsenGuruController::class, 'update'])
            ->name('absensi.guru.update');

        Route::delete('/delete/{id}', [AbsenGuruController::class, 'destroy'])
            ->name('absensi.guru.delete');

        Route::get('/hari-ini', [AbsenGuruController::class, 'hariIni'])
            ->name('absensi.guru.hariini');
    });



// profil
    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil');

    // rekap absensi
    Route::get('/absensi-pengajar/rekap', [RekapAbsensiGuruController::class, 'index'])
        ->name('absensi.guru.rekap');

    Route::get('/absensi-pengajar/rekap/detail/{id}', [RekapAbsensiGuruController::class, 'detail'])
        ->name('absensi.guru.rekap.detail');
});