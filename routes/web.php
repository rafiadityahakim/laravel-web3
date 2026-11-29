<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\CatatanCsvController;
use App\Http\Controllers\HaloController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'catatan.index' : 'login');
})->name('home');
Route::get('/halo', [HaloController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/kontak', [KontakController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::get('/catatan', [CatatanController::class, 'index'])->name('catatan.index');
    Route::get('/catatan/tambah', [CatatanController::class, 'create'])->name('catatan.create');
    Route::post('/catatan', [CatatanController::class, 'store'])->name('catatan.store');
    Route::post('/catatan/import', [CatatanCsvController::class, 'import'])->name('catatan.import');
    Route::get('/catatan/export', [CatatanCsvController::class, 'export'])->name('catatan.export');
    Route::patch('/catatan/{catatan}/archive', [CatatanController::class, 'archive'])->name('catatan.archive');
    Route::patch('/catatan/{catatan}/restore', [CatatanController::class, 'restore'])->name('catatan.restore');
    Route::get('/catatan/{catatan}/lampiran', [CatatanController::class, 'downloadAttachment'])
        ->name('catatan.attachment');
    Route::get('/catatan/{catatan}/edit', [CatatanController::class, 'edit'])->name('catatan.edit');
    Route::put('/catatan/{catatan}', [CatatanController::class, 'update'])->name('catatan.update');
    Route::delete('/catatan/{catatan}', [CatatanController::class, 'destroy'])->name('catatan.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
