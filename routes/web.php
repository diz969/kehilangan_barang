<?php

use App\Http\Controllers\ItemReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', [ItemReportController::class, 'index'])->name('laporan.index');
Route::get('/laporan/{laporan}', [ItemReportController::class, 'show'])->name('laporan.show');


Route::middleware('auth')->group(function () {
    Route::get('/laporan-baru', [ItemReportController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [ItemReportController::class, 'store'])->name('laporan.store');
    Route::delete('/laporan/{laporan}', [ItemReportController::class, 'destroy'])->name('laporan.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
