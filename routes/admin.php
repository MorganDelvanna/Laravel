<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/login', [AdminController::class, 'login'])->name('admin.login');

Route::post('/login', [AdminController::class, 'loginPost'])->name('admin.login.post');

Route::middleware(['auth','admin'])->prefix('admin')->group(function() {
    Route::get('/', function() { return view('admin.dashboard'); })->name('admin.dashboard');
    Route::get('/email-list', [AdminController::class, 'emailList'])->name('admin.emailList');
    Route::post('/email-list/{uuid}/resend', [AdminController::class, 'resendEmail'])->name('admin.emailList.resend');
    Route::get('/blacklist', [AdminController::class, 'blacklist'])->name('admin.blacklist');
    Route::post('/blacklist', [AdminController::class, 'addBlacklistedEmail'])->name('admin.blacklist.add');
    Route::delete('/blacklist/{email}', [AdminController::class, 'deleteBlacklistedEmail'])->name('admin.blacklist.delete');
    // Add more admin routes here
});
