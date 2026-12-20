<?php
use App\Http\Controllers\ItemReportController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\Petugas\ClaimReviewController;
use App\Http\Controllers\Petugas\ReportReviewController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
Route::get('/',[ItemReportController::class,'index'])->name('laporan.index');
Route::get('/laporan/{laporan}',[ItemReportController::class,'show'])->name('laporan.show');
Route::view('/tentang','pages.tentang.index')->name('tentang');
Route::view('/panduan','pages.panduan.index')->name('panduan');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard',fn()=>to_route('laporan.index'))->name('dashboard');
    Route::get('/laporan-baru',[ItemReportController::class,'create'])->name('laporan.create');
    Route::post('/laporan',[ItemReportController::class,'store'])->name('laporan.store');
    Route::delete('/laporan/{laporan}',[ItemReportController::class,'destroy'])->name('laporan.destroy');
    Route::post('/laporan/{report}/klaim',[ClaimController::class,'store'])->name('klaim.store');
    Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class,'destroy'])->name('profile.destroy');
});
Route::middleware(['auth','petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('klaim',[ClaimReviewController::class,'index'])->name('klaim.index');
    Route::patch('klaim/{claim}/approve',[ClaimReviewController::class,'approve'])->name('klaim.approve');
    Route::patch('klaim/{claim}/reject',[ClaimReviewController::class,'reject'])->name('klaim.reject');
    Route::get('klaim/{claim}/bukti',[ClaimReviewController::class,'proof'])->name('klaim.proof');
    Route::get('laporan',[ReportReviewController::class,'index'])->name('laporan.index');
    Route::patch('laporan/{report}/verify',[ReportReviewController::class,'verify'])->name('laporan.verify');
});
require __DIR__.'/auth.php';
