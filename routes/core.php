<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Core Platform, RBAC, Workflow & AI Routes (DEV 2)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('core')->name('core.')->group(function () {
    // DEV 2 sẽ khai báo routes cho:
    // - users, departments, roles (quản lý nhân viên & phân quyền)
    // - workflows, approval-requests (cấu hình luồng duyệt & xử lý duyệt)
    // - ai-logs (nhật ký phân tích AI)
});
