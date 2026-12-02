<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Warehouse & Procurement Routes (DEV 1)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('warehouse')->name('warehouse.')->group(function () {
    // DEV 1 sẽ khai báo routes cho:
    // - categories, units, suppliers, products, low-stock
    // - inventory-transactions (nhập / xuất kho nội bộ)
    // - purchases & purchase-quotations (đề xuất mua hàng & báo giá)
});
