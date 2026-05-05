<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SellerController;
use App\Http\Controllers\Admin\AdminCarController;
use App\Http\Controllers\Admin\CommissionController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\CarController as SellerCarController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CarController as FrontendCarController;

// ======================
// الصفحات العامة (Frontend)
// ======================
// Routes المصادقة (Login, Register, Logout)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// السيارات
Route::get('/cars', [FrontendCarController::class, 'index'])->name('cars.index');
Route::get('/cars/{id}/edit', [SellerCarController::class, 'edit'])->name('seller.cars.edit');
Route::put('/cars/{id}', [SellerCarController::class, 'update'])->name('seller.cars.update');
Route::get('/cars/search', [FrontendCarController::class, 'search'])->name('cars.search');
Route::get('/cars/{id}', [FrontendCarController::class, 'show'])->name('cars.show');
Route::post('/cars', [SellerCarController::class, 'store'])->name('seller.cars.store');
// ======================
// لوحة تحكم البائع (Seller)
// ======================
Route::prefix('seller')->middleware(['auth', 'seller'])->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('seller.dashboard');

    // إدارة السيارات للبائع
    Route::resource('cars', SellerCarController::class)->except(['show']);
    Route::post('/cars/{id}/mark-as-sold', [SellerCarController::class, 'markAsSold'])->name('seller.cars.markAsSold');
});

// ======================
// لوحة تحكم الأدمن (Admin)
// ======================
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // إدارة البائعين
   Route::prefix('seller')->middleware(['auth', 'seller'])->group(function () {
    
    // إدارة البائعين
    Route::get('/sellers', [SellerController::class, 'index'])->name('admin.sellers.index');
    Route::get('/sellers/{id}', [SellerController::class, 'show'])->name('admin.sellers.show');
    Route::post('/sellers/{id}/activate', [SellerController::class, 'activate'])->name('admin.sellers.activate');
    Route::post('/sellers/{id}/deactivate', [SellerController::class, 'deactivate'])->name('admin.sellers.deactivate');
    Route::delete('/sellers/{id}', [SellerController::class, 'destroy'])->name('admin.sellers.destroy');
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('seller.dashboard');
    Route::get('/cars', [SellerCarController::class, 'index'])->name('seller.cars.index');
    Route::get('/cars/create', [SellerCarController::class, 'create'])->name('seller.cars.create');
    Route::post('/cars', [SellerCarController::class, 'store'])->name('seller.cars.store');
    Route::get('/cars/{id}/edit', [SellerCarController::class, 'edit'])->name('seller.cars.edit');
    Route::put('/cars/{id}', [SellerCarController::class, 'update'])->name('seller.cars.update');
    Route::delete('/cars/{id}', [SellerCarController::class, 'destroy'])->name('seller.cars.destroy');
    Route::post('/cars/{id}/mark-as-sold', [SellerCarController::class, 'markAsSold'])->name('seller.cars.markAsSold');
});

    // إدارة السيارات
    Route::get('/cars', [AdminCarController::class, 'index'])->name('admin.cars.index');
    Route::delete('/cars/{id}', [AdminCarController::class, 'destroy'])->name('admin.cars.destroy');

    // إدارة العمولات
    Route::get('/commissions', [CommissionController::class, 'index'])->name('admin.commissions.index');
    Route::post('/commissions/{id}/pay', [CommissionController::class, 'pay'])->name('admin.commissions.pay');
});

// ======================
// مسار افتراضي بعد تسجيل الدخول
// ======================
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('seller.dashboard');
})->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';
