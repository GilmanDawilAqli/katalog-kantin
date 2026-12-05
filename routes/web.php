<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

// Halaman Pengunjung (Publik)
Route::get('/', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/stan/{id}', [KatalogController::class, 'show'])->name('katalog.show');

// Autentikasi Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman Admin Dashboard (Dilindungi Login)
Route::middleware(['auth', \App\Http\Middleware\CheckAdminSession::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Stan
    Route::get('/stands/create', [AdminController::class, 'createStand'])->name('stands.create');
    Route::post('/stands', [AdminController::class, 'storeStand'])->name('stands.store');
    Route::get('/stands/{stand}/edit', [AdminController::class, 'editStand'])->name('stands.edit');
    Route::put('/stands/{stand}', [AdminController::class, 'updateStand'])->name('stands.update');
    Route::delete('/stands/{stand}', [AdminController::class, 'destroyStand'])->name('stands.destroy');

    // CRUD Menu per Stan
    Route::get('/stands/{stand}/menus', [AdminController::class, 'manageMenus'])->name('menus.index');
    Route::get('/stands/{stand}/menus/create', [AdminController::class, 'createMenu'])->name('menus.create');
    Route::post('/stands/{stand}/menus', [AdminController::class, 'storeMenu'])->name('menus.store');
    Route::get('/menus/{menu}/edit', [AdminController::class, 'editMenu'])->name('menus.edit');
    Route::put('/menus/{menu}', [AdminController::class, 'updateMenu'])->name('menus.update');
    Route::delete('/menus/{menu}', [AdminController::class, 'destroyMenu'])->name('menus.destroy');
});