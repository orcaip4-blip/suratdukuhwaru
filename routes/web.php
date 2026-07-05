<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Warga\DashboardController as WargaDashboard;
use App\Http\Controllers\Warga\SuratController as WargaSurat;
use App\Http\Controllers\Staff\SuratController as StaffSurat;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Halaman awal
Route::get('/', function () {
    return view('home'); // tergantung nama view blade 
});

// Login & Logout
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// Modul Fitur Warga (hanya role=warga)
Route::prefix('warga')->name('warga.')->middleware(['auth','role:warga'])->group(function () {
    Route::get('/dashboard', [WargaDashboard::class, 'index'])->name('dashboard');
    Route::post('/warga/surat', [WargaSurat::class, 'store'])->name('warga.surat.store');
    Route::get('/surat', [WargaSurat::class, 'index'])->name('surat.index');
    Route::get('/surat/buat', [WargaSurat::class, 'create'])->name('surat.create');
    Route::post('/surat/kirim', [WargaSurat::class, 'store'])->name('surat.store');
    Route::get('/surat/download/{id}', [WargaSurat::class, 'download'])->name('surat.download');
    Route::get('/surat/cetak/{id}', [WargaSurat::class, 'cetak'])->name('surat.cetak');
});

// Modul Fitur Staff (hanya role=staff)
Route::prefix('staff')->name('staff.')->middleware(['auth','role:staff'])->group(function () {
    Route::get('/dashboard', [StaffSurat::class, 'index'])->name('dashboard');
    Route::post('/surat/approve/{id}', [StaffSurat::class, 'approve'])->name('surat.approve');
    Route::post('/surat/reject/{id}', [StaffSurat::class, 'reject'])->name('surat.reject');
   Route::get('/staff/surat/{id}/pdf', [\App\Http\Controllers\Staff\SuratController::class, 'downloadPdf'])
    ->name('staff.surat.pdf');


});
