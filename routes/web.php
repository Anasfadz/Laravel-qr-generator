<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrCodeController;

use App\Http\Controllers\Auth\LoginController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/', [QrCodeController::class, 'index']);
    Route::get('/create', [QrCodeController::class, 'create'])->name('qrcode.create');
    Route::post('/generate', [QrCodeController::class, 'generate'])->name('qrcode.generate');
    Route::get('/history', [QrCodeController::class, 'getHistory'])->name('qrcode.history');
    Route::post('/history/clear', [QrCodeController::class, 'clearHistory'])->name('qrcode.clear_history');
    Route::delete('/history/{id}', [QrCodeController::class, 'deleteHistoryItem'])->name('qrcode.delete_history');
    Route::get('/history/{id}/scans', [QrCodeController::class, 'getScans'])->name('qrcode.scans');
});

Route::get('/s/{slug}', [QrCodeController::class, 'trackAndRedirect'])->name('qrcode.redirect');


