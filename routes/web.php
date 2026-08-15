<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\UserPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UserPageController::class, 'home'])->name('users.home');
Route::get('/aboutus', [UserPageController::class, 'about'])->name('users.aboutus');
Route::get('/services', [UserPageController::class, 'service'])->name('users.services');
Route::get('/servicedetails/{slug}', [UserPageController::class, 'servicedetails'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('users.servicedetails');
Route::get('/contactus', [UserPageController::class, 'contact'])->name('users.contactus');
Route::post('/send-email', [UserPageController::class, 'sendEmail'])
    ->middleware('throttle:5,1')
    ->name('send.email');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::redirect('/', '/admin/login');
        Route::get('/login', [LoginController::class, 'index'])->name('login');
        Route::post('/login', [LoginController::class, 'authenticate'])
            ->middleware('throttle:5,1')
            ->name('authenticate');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
        Route::get('/change-password', [LoginController::class, 'showChangePasswordForm'])->name('password.edit');
        Route::put('/change-password', [LoginController::class, 'changePassword'])->name('password.update');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

        Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
        Route::get('/banners/create', [BannerController::class, 'createOrEdit'])->name('banners.create');
        Route::post('/banners', [BannerController::class, 'storeOrUpdate'])->name('banners.store');
        Route::get('/banners/{banner}/edit', [BannerController::class, 'createOrEdit'])->name('banners.edit');
        Route::match(['put', 'patch'], '/banners/{banner}', [BannerController::class, 'storeOrUpdate'])->name('banners.update');
        Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');

        Route::get('/about', [AboutController::class, 'createOrEdit'])->name('about.edit');
        Route::put('/about', [AboutController::class, 'storeOrUpdate'])->name('about.update');

        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create', [ServiceController::class, 'createOrEdit'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'storeOrUpdate'])->name('services.store');
        Route::get('/services/{service}/edit', [ServiceController::class, 'createOrEdit'])->name('services.edit');
        Route::match(['put', 'patch'], '/services/{service}', [ServiceController::class, 'storeOrUpdate'])->name('services.update');
        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        Route::get('/team', [TeamController::class, 'index'])->name('team.index');
        Route::get('/team/create', [TeamController::class, 'createOrEdit'])->name('team.create');
        Route::post('/team', [TeamController::class, 'storeOrUpdate'])->name('team.store');
        Route::get('/team/{team}/edit', [TeamController::class, 'createOrEdit'])->name('team.edit');
        Route::match(['put', 'patch'], '/team/{team}', [TeamController::class, 'storeOrUpdate'])->name('team.update');
        Route::delete('/team/{team}', [TeamController::class, 'destroy'])->name('team.destroy');

        Route::get('/contact', [ContactController::class, 'createOrEdit'])->name('contact.edit');
        Route::put('/contact', [ContactController::class, 'storeOrUpdate'])->name('contact.update');
    });
});
