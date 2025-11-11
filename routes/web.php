<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function(){ return redirect()->route('login'); });

// auth
Route::get('login', [AuthController::class,'showLogin'])->name('login');
Route::post('login', [AuthController::class,'login'])->name('login.post');
Route::post('logout', [AuthController::class,'logout'])->name('logout');

// protected
Route::middleware('auth')->group(function(){
    Route::get('dashboard', [DashboardController::class,'index'])->name('dashboard');
    // route yang hanya admin:
    Route::middleware('role:admin')->group(function(){
        // contoh: verifikasi kegiatan
    });
});
