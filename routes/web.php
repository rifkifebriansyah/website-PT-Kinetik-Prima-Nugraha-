<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StrukController;
use App\Http\Controllers\Admin\PengajuanApprovalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('pengajuan', PengajuanController::class)->except(['edit', 'update']);
    Route::get('struk', [StrukController::class, 'index'])->name('struk.index');
    Route::get('struk/{pengajuan}', [StrukController::class, 'show'])->name('struk.show');
    Route::get('struk/{pengajuan}/download', [StrukController::class, 'download'])->name('struk.download');

    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::resource('barang', BarangController::class)->except(['show']);
        Route::resource('pegawai', PegawaiController::class)->except(['show']);

        Route::get('pengajuan', [PengajuanApprovalController::class, 'index'])->name('admin.pengajuan.index');
        Route::get('pengajuan/{pengajuan}/edit', [PengajuanApprovalController::class, 'edit'])->name('admin.pengajuan.edit');
        Route::patch('pengajuan/{pengajuan}', [PengajuanApprovalController::class, 'update'])->name('admin.pengajuan.update');
        Route::post('pengajuan/{pengajuan}/approve', [PengajuanApprovalController::class, 'approve'])->name('admin.pengajuan.approve');
        Route::post('pengajuan/{pengajuan}/reject', [PengajuanApprovalController::class, 'reject'])->name('admin.pengajuan.reject');
        Route::post('pengajuan/{pengajuan}/kirim-struk', [PengajuanApprovalController::class, 'kirimStruk'])->name('admin.pengajuan.kirim-struk');
        Route::get('pengajuan/{pengajuan}/download-struk', [PengajuanApprovalController::class, 'downloadStruk'])->name('admin.pengajuan.download-struk');
    });
});

require __DIR__.'/auth.php';
