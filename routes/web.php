<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaketsController;
use App\Http\Controllers\PelanggansController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksisController;
use App\Models\Pakets;
use App\Models\Pelanggans;
use App\Models\Transaksis;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $pakets = Schema::hasTable('pakets') ? Pakets::all() : collect();

    return view('welcome', compact('pakets'));
});

require __DIR__.'/auth.php';

// ==========================
// ROUTE LOGIN
// ==========================

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');
});

// ==========================
// ROUTE YANG MEMBUTUHKAN LOGIN
// ==========================

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Redirect dashboard utama sesuai role pengguna
    Route::get('/dashboard', function () {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'kasir' => redirect()->route('kasir.dashboard'),
            default => view('dashboard'),
        };
    })->name('dashboard');

    // Kelola profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==========================
    // DASHBOARD ADMIN
    // ==========================

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard', [
                'totalPakets' => Pakets::count(),
                'totalPelanggans' => Pelanggans::count(),
                'totalTransaksis' => Transaksis::count(),
                'totalPendapatan' => Transaksis::where('status_bayar', 'lunas')->sum('total_harga'),
                'transaksiTerbaru' => Transaksis::with(['pelanggan', 'paket'])->latest()->take(5)->get(),
            ]);
        })->name('admin.dashboard');

        // CRUD PAKET / LAYANAN (khusus Admin)
        Route::resource('pakets', PaketsController::class);
    });

    // ==========================
    // DASHBOARD KASIR
    // ==========================

    Route::middleware('role:kasir')->group(function () {
        Route::get('/kasir/dashboard', function () {
            return view('kasir.dashboard', [
                'totalPelanggans' => Pelanggans::count(),
                'transaksiProses' => Transaksis::where('status_laundry', 'proses')->count(),
                'transaksiSelesai' => Transaksis::where('status_laundry', 'selesai')->count(),
                'belumLunas' => Transaksis::where('status_bayar', 'belum lunas')->count(),
                'transaksiTerbaru' => Transaksis::with(['pelanggan', 'paket'])->latest()->take(5)->get(),
            ]);
        })->name('kasir.dashboard');
    });

    // ==========================
    // KELOLA PELANGGAN & TRANSAKSI (Admin & Kasir)
    // ==========================

    Route::middleware('role:admin,kasir')->group(function () {
        Route::resource('pelanggans', PelanggansController::class);
        Route::resource('transaksis', TransaksisController::class);
    });
});
