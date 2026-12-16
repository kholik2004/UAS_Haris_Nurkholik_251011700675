<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalKeretaController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JadwalKeretaController::class, 'publicIndex'])->name('beranda');
Route::get('/projects', [PublicPageController::class, 'projects'])->name('projects');
Route::get('/projects/{jadwal}', [PublicPageController::class, 'projectDetail'])->name('projects.show');
Route::get('/about', [PublicPageController::class, 'about'])->name('about');
Route::get('/contact', [PublicPageController::class, 'contact'])->name('contact');
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [JadwalKeretaController::class, 'dashboard'])->name('dashboard');
    Route::get('/jadwal/pdf', [JadwalKeretaController::class, 'downloadPdf'])->name('jadwal.pdf');
    Route::get('/jadwal/cetak', [JadwalKeretaController::class, 'print'])->name('jadwal.print');
    Route::resource('/jadwal', JadwalKeretaController::class)->except(['show']);
});
