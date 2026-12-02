<?php

use App\Http\Controllers\Warehouse\InventoryCheckController;
use App\Http\Controllers\Warehouse\InventoryTransactionController;
use App\Http\Controllers\Warehouse\MasterDataController;
use App\Http\Controllers\Warehouse\ProductController;
use App\Http\Controllers\Warehouse\PurchaseController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Warehouse & Procurement Routes (DEV 1)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:warehouse,procurement,approver,admin'])
    ->prefix('warehouse')
    ->name('warehouse.')
    ->group(function () {
        // Danh mục gốc: Loại vật tư, Đơn vị tính, Nhà cung cấp
        Route::get('master', [MasterDataController::class, 'index'])->name('master.index');
        Route::post('categories', [MasterDataController::class, 'storeCategory'])->name('categories.store');
        Route::delete('categories/{category}', [MasterDataController::class, 'destroyCategory'])->name('categories.destroy');
        Route::post('units', [MasterDataController::class, 'storeUnit'])->name('units.store');
        Route::delete('units/{unit}', [MasterDataController::class, 'destroyUnit'])->name('units.destroy');
        Route::post('suppliers', [MasterDataController::class, 'storeSupplier'])->name('suppliers.store');
        Route::delete('suppliers/{supplier}', [MasterDataController::class, 'destroySupplier'])->name('suppliers.destroy');

        // Vật tư & Tồn kho
        Route::resource('products', ProductController::class)->except(['show']);

        // Nhập / Xuất kho nội bộ
        Route::get('transactions', [InventoryTransactionController::class, 'index'])->name('transactions.index');
        Route::post('transactions', [InventoryTransactionController::class, 'store'])->name('transactions.store');

        // Kiểm kê & Cân bằng kho
        Route::get('checks', [InventoryCheckController::class, 'index'])->name('checks.index');
        Route::get('checks/create', [InventoryCheckController::class, 'create'])->name('checks.create');
        Route::post('checks', [InventoryCheckController::class, 'store'])->name('checks.store');
        Route::get('checks/{check}', [InventoryCheckController::class, 'show'])->name('checks.show');
        Route::post('checks/{check}/complete', [InventoryCheckController::class, 'complete'])->name('checks.complete');

        // Đề xuất mua hàng & Báo giá
        Route::get('purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
        Route::post('purchases/{purchase}/submit', [PurchaseController::class, 'submit'])->name('purchases.submit');
        Route::post('purchases/{purchase}/receive', [PurchaseController::class, 'receive'])->name('purchases.receive');
    });
