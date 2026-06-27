<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SuratController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// 🔥 WAJIB ADA: Load route Login & Register dari Breeze
require __DIR__.'/auth.php';

// Redirect Dashboard sesuai Role
Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('masyarakat.dashboard');
})->middleware(['auth'])->name('dashboard');

// Rute Masyarakat
Route::middleware(['auth', 'role:masyarakat'])->group(function () {
    Route::get('/dashboard/masyarakat', [SuratController::class, 'dashboardMasyarakat'])->name('masyarakat.dashboard');
    Route::resource('surat', SuratController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/surat/{id}/download', [SuratController::class, 'download'])->name('surat.download');
});

// Rute Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard/admin', [SuratController::class, 'dashboardAdmin'])->name('admin.dashboard');
    Route::post('/surat/{id}/approve', [SuratController::class, 'approve'])->name('surat.approve');
    Route::post('/surat/{id}/reject', [SuratController::class, 'reject'])->name('surat.reject');
});

// Profile Routes (untuk edit nama, email, password)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});