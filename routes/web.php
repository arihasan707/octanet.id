<?php

use App\Http\Controllers\Admin\AgenController;
use App\Models\Area;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Agen\BankController;
use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Agen\PelangganController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Agen\PencairanDanaController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Http\Controllers\Admin\PermintaanPelangganBaruController;
use App\Http\Controllers\Admin\PermintaanPencairanDanaController;
use App\Http\Controllers\Agen\DashboardController as AgenDashboard;
use App\Http\Controllers\Admin\PelangganController as adminPelangganController;
use App\Http\Controllers\Admin\PermintaanAgenBaruController;
use App\Http\Controllers\Agen\PaymentController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaArtikelController;
use App\Http\Controllers\KeagenanController;
use App\Http\Controllers\LayananController;

Route::middleware('guestOnly')->group(function () {
    Route::get('/', BerandaController::class)->name('beranda');

    Route::get('/tentang-kami', function () {
        return view('tentang-kami');
    })->name('tentang');

    Route::get('/layanan-dan-harga', [LayananController::class, 'index'])->name('price');

    Route::get('/berita-dan-artikel', [BeritaArtikelController::class, 'index'])->name('berita-artikel');

    Route::controller(KeagenanController::class)->name('keagenan')->group(function () {
        // Route dengan middleware 'parameter'
        Route::middleware('parameter')->group(function () {
            Route::get('/info-keagenan', 'index'); // name: keagenan
            Route::get('/agen/form-data', 'daftar')->name('.daftar'); // name: keagenan.daftar
        });

        // Route POST (tanpa middleware 'parameter')
        Route::post('/info-keagenan/store', 'store')->name('.store'); // name: keagenan.store
        Route::post('/agen/form-data', 'verifikasi')->name('.verifikasi');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'agenMiddleware'])->group(function () {
    Route::get('/agen/dashboard', [AgenDashboard::class, 'index'])->name('agen.dashboard');
    //pelanggan
    Route::get('/agen/pelanggan', [PelangganController::class, 'index'])->name('agen.pelanggan');
    Route::post('/agen/pelanggan/cek-nik', [PelangganController::class, 'cekNik']);
    Route::post('/agen/pelanggan/store', [PelangganController::class, 'store'])->name('agen.pelanggan.store');
    Route::get('/agen/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('agen.pelanggan.edit');
    Route::put('/agen/pelanggan/{id}/update', [PelangganController::class, 'update'])->name('agen.pelanggan.update');
    Route::get('/agen/pelanggan/{id}/histori-pembayaran', [PelangganController::class, 'getHistori']);
    //pencairan dana
    Route::middleware('bankMiddleware')->get('/agen/pencairan-dana', [PencairanDanaController::class, 'index'])->name('agen.pencairanDana');
    Route::post('/agen/pencairan-dana/store', [PencairanDanaController::class, 'store'])->name('agen.pencairanDana.store');
    //bank transfer
    Route::get('/agen/bank/', [BankController::class, 'index'])->name('agen.bank');
    Route::post('/agen/bank/store', [BankController::class, 'store'])->name('agen.bank.store');
    Route::post('/agen/bank/{id}/update', [BankController::class, 'update'])->name('agen.bank.update');
    //history pembayaran
    // Route::get('agen/pelanggan/histori-pembayaran', [PaymentController::class])->name('agen.historiPembayaran');
});

Route::middleware(['auth', 'adminMiddleware'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Produk & Kategori
        Route::prefix('produk')->name('product')->group(function () {
            Route::controller(ProductController::class)->group(function () {
                Route::get('/', 'index');
                Route::post('/store', 'store')->name('.store');
                Route::put('/{id}/update', 'update')->name('.update');
                Route::delete('/{id}/delete', 'destroy')->name('.delete');
            });

            Route::prefix('kategori')
                ->name('.kategori')
                ->controller(KategoriController::class)
                ->group(function () {
                    Route::get('/', 'index');
                    Route::post('/store', 'store')->name('.store');
                });
        });

        // Area Coverage
        Route::prefix('area')
            ->name('area')
            ->controller(AreaController::class)
            ->group(function () {
                Route::get('/', 'index');
                Route::post('/store', 'store')->name('.store');
                Route::post('/update', 'update')->name('.update');
            });

        // Permintaan Agen Baru & Verifikasi
        Route::controller(PermintaanAgenBaruController::class)->group(function () {
            Route::get('/req/agen-baru', 'index')->name('req.agen');
            Route::put('/agen/{id}/verifikasi', 'verifikasi')->name('agen.verifikasi');
        });

        // Permintaan Pelanggan Baru
        Route::prefix('req/pelanggan-baru')
            ->name('req.pelanggan')
            ->controller(PermintaanPelangganBaruController::class)
            ->group(function () {
                Route::get('/', 'index');
                Route::post('/{id}/update', 'update')->name('.update');
            });

        // Permintaan Pencairan Dana
        Route::prefix('req/pencairan-dana')
            ->name('req.pencairan')
            ->controller(PermintaanPencairanDanaController::class)
            ->group(function () {
                Route::get('/', 'index');
                Route::post('/{pencairan}/update', 'update')->name('.update');
            });

        // Pelanggan
        Route::controller(adminPelangganController::class)->group(function () {
            Route::get('/pelanggan', 'index')->name('pelanggan');
            Route::post('/pelanggan/{id}/update', 'update')->name('pelanggan.update');
            Route::get('/download/{filename}', 'download')->name('download');
        });

        Route::prefix('agen')
            ->name('agen')
            ->controller(AgenController::class)
            ->group(function () {
                Route::get('/', 'index');
                Route::put('/{id}/update', 'update')->name('.update');
                Route::patch('/{id}/toggle-status', 'toggleStatus')->name('.toggle');
            });

        // Banner
        Route::prefix('banner')
            ->name('banner')
            ->controller(BannerController::class)
            ->group(function () {
                Route::get('/', 'index');
                Route::post('/store', 'store')->name('.store');
                Route::delete('/{id}/delete', 'destroy')->name('.delete');
            });
    });

require __DIR__ . '/auth.php';
