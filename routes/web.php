<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ListingController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('listings.index'));

Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');

Route::middleware('guest')->group(function () {
    Route::get('/register',  [RegisteredUserController::class,      'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class,      'store']);
    Route::get('/login',     [AuthenticatedSessionController::class,'create'])->name('login');
    Route::post('/login',    [AuthenticatedSessionController::class,'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::middleware('auth')->prefix('cars')->name('cars.')->group(function () {
    Route::get('/',                   [CarController::class, 'index'])->name('index');
    Route::get('/create',             [CarController::class, 'create'])->name('create');
    Route::post('/lookup',            [CarController::class, 'lookup'])->name('lookup');
    Route::post('/',                  [CarController::class, 'store'])->name('store');
    Route::delete('/{car}/remove',    [CarController::class, 'destroy'])->name('destroy');
    Route::get('/{car}/pdf',          [CarController::class, 'pdf'])->name('pdf');
    Route::get('/{car}',              [CarController::class, 'show'])->name('show');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tags',      [AdminController::class, 'tags'])->name('tags');
    Route::get('/sellers',   [AdminController::class, 'sellers'])->name('sellers');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/data', [AdminController::class, 'dashboardData'])->name('dashboard.data');
});

require __DIR__.'/auth.php';
