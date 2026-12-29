<?php

use App\Http\Controllers\Admin\SpmbSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/admin/spmb', [SpmbSettingController::class, 'edit'])->name('admin.spmb');
Route::put('/admin/spmb', [SpmbSettingController::class, 'update'])->name('admin.spmb.update');
Route::permanentRedirect('/admin/ppdb', '/admin/spmb');
