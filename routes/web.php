<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\LogbookController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SopController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\UserController;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $totalTugas = Tugas::count();
    $tugasProses = Tugas::where('status', 'proses')->count();
    $tugasSelesai = Tugas::where('status', 'selesai')->count();
    $tugasTerbaru = Tugas::with('user')->latest()->take(3)->get();

    $totalKaryawan = User::where('jabatan', 'Karyawan')->count();
    $progresTim = $totalTugas > 0 ? round(($tugasSelesai / $totalTugas) * 100) : 0;

    $authUser = Auth::user();
    if ($authUser && $authUser->jabatan === 'Karyawan') {
        $tugasKaryawanList = Tugas::where('user_id', $authUser->id)->latest()->take(3)->get();
        $tugasKaryawanSelesai = Tugas::where('user_id', $authUser->id)->where('status', 'selesai')->count();
    } else {
        $tugasKaryawanList = $tugasTerbaru;
        $tugasKaryawanSelesai = $tugasSelesai;
    }

    return view('welcome', [
        'totalTugas' => $totalTugas,
        'tugasProses' => $tugasProses,
        'tugasSelesai' => $tugasSelesai,
        'tugasTerbaru' => $tugasTerbaru,
        'totalKaryawan' => $totalKaryawan,
        'progresTim' => $progresTim,
        'tugasKaryawanList' => $tugasKaryawanList,
        'tugasKaryawanSelesai' => $tugasKaryawanSelesai,
    ]);
})->name('welcome');


Route::middleware('isLogin')->group(function(){
    Route::get('login',[AuthController::class, 'login'])->name('login');
    Route::post('login',[AuthController::class, 'loginProses'])->name('loginProses');

    //register
    Route::get('register', [AuthController::class, 'register'])->name('register');
    Route::post('register', [AuthController::class, 'registerProses'])->name('registerProses');
});



Route::post('logout',[AuthController::class, 'logout'])->name('logout');

Route::middleware('checkLogin')->group(function(){
Route::get('dashboard',[DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/export/excel', [DashboardController::class, 'exportExcel'])->name('dashboard.export.excel');
Route::get('/dashboard/export/pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export.pdf');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('panduan-sop', [SopController::class, 'index'])->name('sop.index');
Route::post('panduan-sop', [SopController::class, 'store'])->name('sop.store');
Route::put('panduan-sop/{id}', [SopController::class, 'update'])->name('sop.update');
Route::delete('panduan-sop/{id}', [SopController::class, 'destroy'])->name('sop.destroy');

Route::get('tugas',[TugasController::class, 'index'])->name('tugas');
Route::patch('tugas/{id}/selesai',[TugasController::class, 'selesai'])->name('tugasSelesai');
Route::get('tugas/pdf',[TugasController::class, 'pdf'])->name('tugasPdf');

Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
Route::post('/presensi/masuk', [PresensiController::class, 'masuk'])->name('presensi.masuk');
Route::post('/presensi/pulang', [PresensiController::class, 'pulang'])->name('presensi.pulang');

//logbook
Route::get('/logbook', [LogbookController::class, 'index'])->name('logbook.index');
Route::post('/logbook', [LogbookController::class, 'store'])->name('logbook.store');

Route::get('/pengajuan-izin', [IzinController::class, 'index'])->name('izin.index');
Route::post('/pengajuan-izin', [IzinController::class, 'store'])->name('izin.store');
Route::patch('/pengajuan-izin/{id}/status', [IzinController::class, 'updateStatus'])->name('izin.status');
Route::delete('/pengajuan-izin/{id}', [IzinController::class, 'destroy'])->name('izin.destroy');

//Pengumuman
Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
Route::put('/pengumuman/{id}', [PengumumanController::class, 'update'])->name('pengumuman.update');
Route::delete('/pengumuman/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');

Route::middleware('isAdmin')->group(function(){

    Route::get('user',[UserController::class, 'index'])->name('user');
    Route::get('user/create',[UserController::class, 'create'])->name('userCreate');
    Route::post('user/store',[UserController::class, 'store'])->name('userStore');
    Route::get('user/edit/{id}',[UserController::class, 'edit'])->name('userEdit');
    Route::post('user/update/{id}',[UserController::class, 'update'])->name('userUpdate');
    Route::delete('user/destroy/{id}',[UserController::class, 'destroy'])->name('userDestroy');

    Route::get('user/excel',[UserController::class, 'excel'])->name('userExcel');
    Route::get('user/pdf',[UserController::class, 'pdf'])->name('userPdf');

    Route::get('tugas/create',[TugasController::class, 'create'])->name('tugasCreate');
    Route::post('tugas/store',[TugasController::class, 'store'])->name('tugasStore');
    Route::get('tugas/edit/{id}',[TugasController::class, 'edit'])->name('tugasEdit');
    Route::post('tugas/update/{id}',[TugasController::class, 'update'])->name('tugasUpdate');
    Route::delete('tugas/destroy/{id }',[TugasController::class, 'destroy'])->name('tugasDestroy');

    Route::get('tugas/excel',[TugasController::class, 'excel'])->name('tugasExcel');
    
});


});

