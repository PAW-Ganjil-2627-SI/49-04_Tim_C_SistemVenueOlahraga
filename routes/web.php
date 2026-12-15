
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\InstrukturController;
use App\Http\Controllers\AlatController;
use App\Models\Lapangan;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Endpoint API untuk praktikum deployment
Route::get('/api/lapangan', function () {
    return response()->json(Lapangan::all());
});

// Route yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/admin/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('admin');

    Route::get('/pelanggan/dashboard', function () {
        if (auth()->user()->role !== 'pelanggan') {
            abort(403, 'Unauthorized. Khusus Pelanggan!');
        }

        return redirect()->route('dashboard');
    });

    // Route khusus admin
    Route::middleware('admin')->group(function () {

        Route::resource('lapangan', LapanganController::class)
            ->except(['index', 'show']);

    });

    // Route Lapangan
    Route::get('/lapangan', [LapanganController::class, 'index'])
        ->name('lapangan.index');

    Route::get('/lapangan/{lapangan}', [LapanganController::class, 'show'])
        ->name('lapangan.show');

    // Route Pelanggan
    Route::resource('pelanggan', PelangganController::class);

    // Route Instruktur
    Route::resource('instruktur', InstrukturController::class);

    // Route Alat
    Route::resource('alat', AlatController::class);

    // Route Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// Authentication Routes
require __DIR__.'/auth.php';