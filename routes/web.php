<?php

use App\Http\Controllers\Admin\AdminAuthenticationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
    //Dùng từ khóa can để kiểm tra gate 
    // })->middleware(['auth', 'can:access-admin'])->name('dashboard');
})->middleware(['auth'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Route::get('/dash', [PostController::class, 'edit'])->name('profile.showDashboard');

    Route::resource('/posts', PostController::class);
});

require __DIR__ . '/auth.php';

// //Route cho admin
// Route::prefix('admin')->name('admin.')->group(function () {
//     Route::get('login', [AdminAuthenticationController::class, 'showLogin'])->name('login');
//     Route::post('login', [AdminAuthenticationController::class, 'login'])->name('login.submit');
//     Route::middleware('admin.auth')->group(function () {
//         Route::get('dashboard', [AdminAuthenticationController::class, 'index'])->name('dashboard');
//         Route::get('logout', [AdminAuthenticationController::class, 'logout'])->name('logout');
//     });
// });