<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\SiteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminLokasiController;
use App\Http\Controllers\AdminPromoController;
use App\Http\Controllers\KonfigurasiController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\BerandaController;

use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\RegisteredUserController;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/menu', [SiteController::class, 'menu'])->name('menu');
Route::get('/menu/{id}', [SiteController::class, 'show'])->name('menu.detail');
Route::get('/lokasi', [SiteController::class, 'lokasi'])->name('lokasi');
Route::get('/cara-pesan', [SiteController::class, 'caraPesan'])->name('cara_pesan');
Route::get('/tentang-kami', [SiteController::class, 'tentangKami'])->name('about');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest', 'throttle:login']);

Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');

Route::prefix('martabak-admin-bos')->group(function () {

    Route::middleware('guest:web')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])
            ->name('admin.login');

        Route::post('/login', [AdminAuthController::class, 'login'])
            ->name('admin.login.submit');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->middleware(['auth:web', 'admin'])
        ->name('admin.logout');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin'
])->group(function () {

    Route::get('/martabak-admin-bos', function () {
        return redirect()->route('admin.menu');
    })->name('admin.entry');

    Route::get('/admin/menu', [AdminMenuController::class, 'index'])->name('admin.menu');
    Route::post('/admin/menu', [AdminMenuController::class, 'store'])->name('admin.menu.store');
    Route::get('/admin/menu/{id}/edit', [AdminMenuController::class, 'edit'])->name('admin.menu.edit');
    Route::put('/admin/menu/{id}', [AdminMenuController::class, 'update'])->name('admin.menu.update');
    Route::delete('/admin/menu/{id}', [AdminMenuController::class, 'destroy'])->name('admin.menu.destroy');
    Route::delete('/admin/menu/image/{id}', [AdminMenuController::class, 'destroyImage'])->name('admin.menu.image.destroy');
    Route::delete('/admin/menu/variant/{id}', [AdminMenuController::class, 'destroyVariant'])->name('admin.menu.variant.destroy');

    Route::get('/admin/lokasi', [AdminLokasiController::class, 'index'])->name('admin.lokasi');
    Route::post('/admin/lokasi', [AdminLokasiController::class, 'store'])->name('admin.lokasi.store');
    Route::get('/admin/lokasi/{id}/edit', [AdminLokasiController::class, 'edit'])->name('admin.lokasi.edit');
    Route::put('/admin/lokasi/{id}', [AdminLokasiController::class, 'update'])->name('admin.lokasi.update');
    Route::delete('/admin/lokasi/{id}', [AdminLokasiController::class, 'destroy'])->name('admin.lokasi.destroy');

    Route::get('/admin/promo', [AdminPromoController::class, 'index'])->name('admin.promo');
    Route::post('/admin/promo', [AdminPromoController::class, 'store'])->name('admin.promo.store');
    Route::get('/admin/promo/{id}/edit', [AdminPromoController::class, 'edit'])->name('admin.promo.edit');
    Route::put('/admin/promo/{id}', [AdminPromoController::class, 'update'])->name('admin.promo.update');
    Route::delete('/admin/promo/{id}', [AdminPromoController::class, 'destroy'])->name('admin.promo.destroy');

    Route::get('/admin/pengaturan', [KonfigurasiController::class, 'index'])->name('admin.pengaturan');
    Route::put('/admin/pengaturan', [KonfigurasiController::class, 'update'])->name('admin.pengaturan.update');

    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::put('/users/{id}/role', [UserController::class, 'updateRole'])->name('user.update.role');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});
