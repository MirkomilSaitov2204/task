<?php

use App\Http\Controllers\Api\BatchProfitController;
use App\Http\Controllers\Api\BatchRefundController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductAvailabilityController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\StorageReportController;
use Illuminate\Support\Facades\Route;

Route::post('purchases', [PurchaseController::class, 'store'])->name('purchases.store');
Route::post('batches/{batch}/refunds', [BatchRefundController::class, 'store'])->name('batches.refunds.store');
Route::get('products/available', [ProductAvailabilityController::class, 'index'])->name('products.available');
Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('reports/storage/{storage?}', [StorageReportController::class, 'index'])->name('reports.storage');
Route::get('batches/{batch}/profit', [BatchProfitController::class, 'show'])->name('batches.profit');
