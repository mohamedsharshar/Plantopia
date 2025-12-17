<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LiveDataController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SubscriptionController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// صفحة تسجيل الدخول منفصلة
Route::get('/login', function () {
    // إذا كان مسجل دخول بالفعل، حوله حسب دوره
    if (auth()->check()) {
        if (auth()->user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }

    return view('auth.login');
})->name('login');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/dashboard', function () {
    // إذا كان المستخدم أدمن، حوله للوحة التحكم
    if (auth()->user()->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Admin\AdminController::class, 'login'])->name('login');
    Route::post('/login', [App\Http\Controllers\Admin\AdminController::class, 'authenticate'])->name('authenticate');
    Route::post('/logout', [App\Http\Controllers\Admin\AdminController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');

        // Admin Profile Routes
        Route::get('/profile', [App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('profile.update');

        Route::resource('users', App\Http\Controllers\Admin\UserController::class);
        Route::resource('roles', App\Http\Controllers\Admin\RoleController::class);
    });
});

// Contact Routes
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact');
Route::post('/contact', [ContactController::class, 'sendMail'])->name('contact.send');

// Live Data Routes
Route::get('/live-data', [LiveDataController::class, 'index']);
Route::get('/api/get-live-data', function () {
    return response()->json([
        'temperature' => [rand(20, 30), rand(20, 30), rand(20, 30), rand(20, 30), rand(20, 30)],
        'humidity' => [rand(30, 50), rand(30, 50), rand(30, 50), rand(30, 50), rand(30, 50)]
    ]);
});

// Other Routes
Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
