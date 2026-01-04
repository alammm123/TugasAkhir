<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

//Auth
Route::get('/', function () {
    return view('landing');
});
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'registerView']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Resident (User)
    Route::resource('resident', ResidentController::class);

    // Complaint
    Route::resource('complaint', ComplaintController::class);

    // Admin Complaint Management
    Route::get('/admin/complaint', [ComplaintController::class, 'adminIndex'])->name('admin.complaint.index');
    Route::put('/admin/complaint/{id}/status', [ComplaintController::class, 'updateStatus'])->name('admin.complaint.updateStatus');
    Route::get('/admin/complaint/{id}', [ComplaintController::class, 'adminShow'])->name('admin.complaint.show');
    Route::delete('/admin/complaint/{id}', [ComplaintController::class, 'adminDestroy'])->name('admin.complaint.destroy');

    Route::get('/account-list', [UserController::class, 'account_list_view']);
    Route::get('/account-request', [UserController::class, 'account_request_view']);
    Route::post('/account-request/approval/{id}', [UserController::class, 'account_approval']);
});