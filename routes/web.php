<?php

use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiPeminjamanController;
use App\Models\Peralatan;
use App\Models\TransaksiPeminjaman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalPeralatan = Peralatan::count();
    $totalStok = Peralatan::sum('stok');
    $sedangDipinjam = TransaksiPeminjaman::where('status', 'dipinjam')->count();
    $sudahDikembalikan = TransaksiPeminjaman::where('status', 'dikembalikan')->count();

    return view('dashboard', compact(
        'totalPeralatan',
        'totalStok',
        'sedangDipinjam',
        'sudahDikembalikan'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

// Khusus Admin: mengelola data master peralatan dan menghapus transaksi peminjaman
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/peralatan/create', [PeralatanController::class, 'create'])->name('peralatan.create');
    Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.store');
    Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])->name('peralatan.edit');
    Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])->name('peralatan.update');
    Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])->name('peralatan.destroy');

    Route::delete('/peminjaman/{peminjaman}', [TransaksiPeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
});

// Admin & Anggota: melihat katalog peralatan, transaksi peminjaman (dibatasi kepemilikan), & cetak PDF
Route::middleware(['auth', 'role:admin,anggota'])->group(function () {
    Route::get('/peralatan', [PeralatanController::class, 'index'])->name('peralatan.index');

    Route::get('/peminjaman/pdf', [TransaksiPeminjamanController::class, 'pdf'])->name('peminjaman.pdf');
    Route::get('/peminjaman/create', [TransaksiPeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [TransaksiPeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman', [TransaksiPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}/edit', [TransaksiPeminjamanController::class, 'edit'])->name('peminjaman.edit');
    Route::put('/peminjaman/{peminjaman}', [TransaksiPeminjamanController::class, 'update'])->name('peminjaman.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
