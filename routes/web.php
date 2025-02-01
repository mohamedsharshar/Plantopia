<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LiveDataController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use TCG\Voyager\Facades\Voyager;
use App\Http\Controllers\SubscriptionController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
});
Route::get('/about', function () {
    return view('about');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

('logout');

require __DIR__.'/auth.php';

Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});

Route::get('/contact', [ContactController::class, 'showForm']);
Route::post('/contact', [ContactController::class, 'sendMail']);
Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');

    Route::get('/live-data', [LiveDataController::class, 'index']);
    Route::get('/api/get-live-data', function() {
        return response()->json([
            'temperature' => [rand(20, 30), rand(20, 30), rand(20, 30), rand(20, 30), rand(20, 30)], // بيانات عشوائية للحرارة
            'humidity' => [rand(30, 50), rand(30, 50), rand(30, 50), rand(30, 50), rand(30, 50)]    // بيانات عشوائية للرطوبة
        ]);
    });


Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
