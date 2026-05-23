<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\AnalysisController;

Route::get('/', function () { return redirect()->route('login'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/sales', [SaleController::class, 'index'])->name('sale.index');
    Route::post('/sales', [SaleController::class, 'store'])->name('sale.store');
    
    Route::get('/products', [ProductController::class, 'index'])->name('product.index');
    Route::post('/products', [ProductController::class, 'store'])->name('product.store');
    
    Route::get('/analysis-process', [AnalysisController::class, 'process'])->name('analysis.process');
    Route::post('/analysis-run', [AnalysisController::class, 'run'])->name('analysis.run');
    Route::get('/analysis-report', [AnalysisController::class, 'report'])->name('analysis.report');
});
