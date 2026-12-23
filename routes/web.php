<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\InboundTransactionController;
use App\Http\Controllers\OutboundTransactionController;
use App\Http\Controllers\ReportController;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard - accessible by all authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Products - view for all, modify for admin only
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    
    Route::middleware('permission:create_product')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    });
    
    Route::middleware('role:Admin')->group(function () {
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });
    
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

    
    // Suppliers - view for all, modify based on role
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    
    Route::middleware('permission:create_supplier')->group(function ()  {
        Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    });
    
    Route::middleware('permission:edit_supplier')->group(function () {
        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    });
    
    Route::middleware('role:Admin')->group(function () {
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    });
    
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');

    
    // Inbound Transactions
    Route::prefix('transactions/inbound')->name('transactions.inbound.')->group(function () {
        Route::get('/', [InboundTransactionController::class, 'index'])->name('index');
        
        Route::middleware('permission:create_inbound_transaction')->group(function () {
            Route::get('/create', [InboundTransactionController::class, 'create'])->name('create');
            Route::post('/', [InboundTransactionController::class, 'store'])->name('store');
        });
        
        Route::get('/{transaction}', [InboundTransactionController::class, 'show'])->name('show');
    });
    
    // Outbound Transactions
    Route::prefix('transactions/outbound')->name('transactions.outbound.')->group(function () {
        Route::get('/', [OutboundTransactionController::class, 'index'])->name('index');
        
        Route::middleware('permission:create_transaction')->group(function () {
            Route::get('/create', [OutboundTransactionController::class, 'create'])->name('create');
            Route::post('/', [OutboundTransactionController::class, 'store'])->name('store');
        });
        
        Route::get('/{transaction}', [OutboundTransactionController::class, 'show'])->name('show');
    });
    
    // Reports - accessible by most roles
    Route::prefix('reports')->name('reports.')->middleware('permission:view_report')->group(function () {
        Route::get('/stock', [ReportController::class, 'stock'])->name('stock');
        Route::get('/valuation', [ReportController::class, 'valuation'])->name('valuation');
        Route::get('/movement', [ReportController::class, 'movement'])->name('movement');
        Route::get('/expiring', [ReportController::class, 'expiring'])->name('expiring');
        Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions');
        
        // Export routes
        Route::get('/export/pdf/{reportType}', [ReportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel/{reportType}', [ReportController::class, 'exportExcel'])->name('export.excel');
    });
});
