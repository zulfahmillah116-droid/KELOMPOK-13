<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StaffDashboardController;
// PERBAIKAN: Tambahkan import line ini agar rute mengenali file Controller Anda
use App\Http\Controllers\LaporanController; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])
        ->name('dashboard');
        
    // Tips: Rute laporan bisa disatukan ke dalam grup middleware auth yang sudah ada
    Route::get('/laporan/pdf',   [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
});
