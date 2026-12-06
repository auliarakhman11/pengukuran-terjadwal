<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SsoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('auth')->group(function () {

    //home
    Route::get('/', [HomeController::class, 'index'])->name('home');
    //endHome

    //loket
    Route::get('loket', [BerkasController::class, 'loket'])->name('loket');
    Route::post('addBerkas', [BerkasController::class, 'addBerkas'])->name('addBerkas');
    Route::patch('editBerkas', [BerkasController::class, 'editBerkas'])->name('editBerkas');
    //endloket

    //penjadwalan
    Route::get('penjadwalan', [BerkasController::class, 'penjadwalan'])->name('penjadwalan');
    Route::get('dropBerkas/{id}', [BerkasController::class, 'dropBerkas'])->name('dropBerkas');
    Route::post('addPengukuranAdmin', [BerkasController::class, 'addPengukuranAdmin'])->name('addPengukuranAdmin');
    Route::get('dropPengkuran/{id}', [BerkasController::class, 'dropPengkuran'])->name('dropPengkuran');
    Route::post('addPengukuranPetugas', [BerkasController::class, 'addPengukuranPetugas'])->name('addPengukuranPetugas');
    Route::post('tutupBerkas', [BerkasController::class, 'tutupBerkas'])->name('tutupBerkas');

    Route::get('exportPenjadwalan', [BerkasController::class, 'exportPenjadwalan'])->name('exportPenjadwalan');
    //endpenjadwalan

    //sps
    Route::get('spsBerkas', [BerkasController::class, 'spsBerkas'])->name('spsBerkas');
    Route::get('cetakSpsBerkas/{id}', [BerkasController::class, 'cetakSpsBerkas'])->name('cetakSpsBerkas');
    Route::post('pembayaranSpsBerkas', [BerkasController::class, 'pembayaranSpsBerkas'])->name('pembayaranSpsBerkas');
    Route::get('selesaiSpsBerkas', [BerkasController::class, 'selesaiSpsBerkas'])->name('selesaiSpsBerkas');

    //end sps

    //pengecekan
    Route::get('pengecekan', [BerkasController::class, 'pengecekan'])->name('pengecekan');
    Route::post('uplaodBerkas', [BerkasController::class, 'uplaodBerkas'])->name('uplaodBerkas');
    Route::get('deleteBerkas/{id}', [BerkasController::class, 'deleteBerkas'])->name('deleteBerkas');
    Route::post('kendalaBerkas', [BerkasController::class, 'kendalaBerkas'])->name('kendalaBerkas');
    Route::get('lanjutPengecekan/{id}', [BerkasController::class, 'lanjutPengecekan'])->name('lanjutPengecekan');
    Route::post('addPengecekanPetugas', [BerkasController::class, 'addPengecekanPetugas'])->name('addPengecekanPetugas');
    //end pengecekan

    //diukur
    Route::get('sudahDiukur/{id}', [BerkasController::class, 'sudahDiukur'])->name('sudahDiukur');
    //enddiukur

    //laporan
    Route::get('kalender', [LaporanController::class, 'kalender'])->name('kalender');
    Route::get('detailPengukuran/{id}', [LaporanController::class, 'detailPengukuran'])->name('detailPengukuran');
    Route::get('laporanPetugasUkur', [LaporanController::class, 'laporanPetugasUkur'])->name('laporanPetugasUkur');
    Route::post('addStatusPu', [LaporanController::class, 'addStatusPu'])->name('addStatusPu');
    Route::get('dropStatusPu/{id}', [LaporanController::class, 'dropStatusPu'])->name('dropStatusPu');
    Route::get('laporanKendala', [LaporanController::class, 'laporanKendala'])->name('laporanKendala');
    Route::get('laporanSudahDiukur', [LaporanController::class, 'laporanSudahDiukur'])->name('laporanSudahDiukur');
    Route::get('laporanPerproses', [LaporanController::class, 'laporanPerproses'])->name('laporanPerproses');
    Route::get('laporanTutupBerkas', [LaporanController::class,'laporanTutupBerkas'])->name('laporanTutupBerkas');
    //end laporan

    //import
    Route::get('importBerkas', [BerkasController::class, 'importBerkas'])->name('importBerkas');
    Route::post('importDataBerkas', [BerkasController::class, 'importDataBerkas'])->name('importDataBerkas');
    //endimport

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    //user
    Route::get('user', [UserController::class, 'index'])->name('user');
    Route::post('user', [UserController::class, 'addUser'])->name('addUser');
    Route::patch('edit-user', [UserController::class, 'editUser'])->name('editUser');
    //enduser


    //block
    Route::get('forbidden-access', [AuthController::class, 'block'])->name('block');
    //endblock

    Route::get('ganti-password', [UserController::class, 'gantiPassword'])->name('gantiPassword');

    Route::post('edit-password', [UserController::class, 'editPassword'])->name('editPassword');
});


Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'login_page'])->name('loginPage');
    Route::post('login', [AuthController::class, 'login'])->name('login');

    // SSO Authentication Routes
    Route::get('/login/sso', [SsoController::class, 'redirect'])->name('sso.login');
    Route::get('/sso/callback', [SsoController::class, 'callback'])->name('sso.callback');
});
