<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HR Routes: Leave & Onboarding (DEV 3)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('hr')->name('hr.')->group(function () {
    // DEV 3 sẽ khai báo routes cho:
    // - leave-requests, leave-balances (xin nghỉ phép)
    // - onboarding-checklists (tiếp nhận nhân sự mới)
    // - dashboard reports & audit-logs
});
