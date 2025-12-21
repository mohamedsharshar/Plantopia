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
        return redirect()->route('garden');
    }

    return view('auth.login');
})->name('login');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/garden', [App\Http\Controllers\GardenController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('garden');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Garden Routes - حديقتي
    Route::post('/garden', [App\Http\Controllers\GardenController::class, 'store'])->name('garden.store');
    Route::get('/garden/{plant}', [App\Http\Controllers\GardenController::class, 'show'])->name('garden.show');
    Route::put('/garden/{plant}', [App\Http\Controllers\GardenController::class, 'update'])->name('garden.update');
    Route::delete('/garden/{plant}', [App\Http\Controllers\GardenController::class, 'destroy'])->name('garden.destroy');
    Route::post('/garden/{plant}/water', [App\Http\Controllers\GardenController::class, 'water'])->name('garden.water');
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

        // Contact Messages Routes
        Route::get('/messages', [App\Http\Controllers\Admin\ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}', [App\Http\Controllers\Admin\ContactMessageController::class, 'show'])->name('messages.show');
        Route::delete('/messages/{message}', [App\Http\Controllers\Admin\ContactMessageController::class, 'destroy'])->name('messages.destroy');
        Route::post('/messages/{message}/mark-read', [App\Http\Controllers\Admin\ContactMessageController::class, 'markAsRead'])->name('messages.mark-read');
        Route::post('/messages/{message}/mark-unread', [App\Http\Controllers\Admin\ContactMessageController::class, 'markAsUnread'])->name('messages.mark-unread');
        Route::post('/messages/mark-all-read', [App\Http\Controllers\Admin\ContactMessageController::class, 'markAllAsRead'])->name('messages.mark-all-read');
        Route::get('/api/messages/unread-count', [App\Http\Controllers\Admin\ContactMessageController::class, 'unreadCount'])->name('messages.unread-count');

        // Subscribers Routes
        Route::get('/subscribers', [App\Http\Controllers\Admin\SubscriberController::class, 'index'])->name('subscribers.index');
        Route::delete('/subscribers/{subscriber}', [App\Http\Controllers\Admin\SubscriberController::class, 'destroy'])->name('subscribers.destroy');
        Route::get('/subscribers/export', [App\Http\Controllers\Admin\SubscriberController::class, 'export'])->name('subscribers.export');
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

// Sensor API Routes (ESP8266)
Route::prefix('api/sensor')->group(function () {
    Route::get('/data', [App\Http\Controllers\SensorController::class, 'getData']);
    Route::post('/pump/on', [App\Http\Controllers\SensorController::class, 'pumpOn']);
    Route::post('/pump/off', [App\Http\Controllers\SensorController::class, 'pumpOff']);
    Route::post('/mode/auto', [App\Http\Controllers\SensorController::class, 'autoMode']);
});

// Other Routes
Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
