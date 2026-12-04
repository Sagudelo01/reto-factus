<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('demo.auth')->group(function (): void {
    Route::get('/', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/facturas/crear', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/facturas', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/facturas/exportar', [InvoiceController::class, 'export'])->name('invoices.export');
    Route::post('/facturas/{invoice}/duplicar', [InvoiceController::class, 'duplicate'])->name('invoices.duplicate');
    Route::get('/facturas/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/facturas/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
});
