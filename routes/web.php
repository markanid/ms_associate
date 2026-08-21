<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MetaDataController;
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

        $resources = [
            'banners' => [
                'controller' => BannerController::class,
                'parameter' => 'banner',
                'show' => true,
            ],
            'services' => [
                'controller' => ServiceController::class,
                'parameter' => 'service',
                'show' => true,
            ],
            'team' => [
                'controller' => TeamController::class,
                'parameter' => 'team',
                'show' => false,
            ],
        ];

        foreach ($resources as $resource => $definition) {
            $controller = $definition['controller'];
            $parameter = $definition['parameter'];

            Route::get("/$resource", [$controller, 'index'])->name("$resource.index");
            Route::get("/$resource/create", [$controller, 'createOrEdit'])->name("$resource.create");
            Route::post("/$resource", [$controller, 'storeOrUpdate'])->name("$resource.store");

            if ($definition['show']) {
                Route::get("/$resource/{{$parameter}}", [$controller, 'show'])->name("$resource.show");
            }

            Route::get("/$resource/{{$parameter}}/edit", [$controller, 'createOrEdit'])->name("$resource.edit");
            Route::match(['put', 'patch'], "/$resource/{{$parameter}}", [$controller, 'storeOrUpdate'])->name("$resource.update");
            Route::delete("/$resource/{{$parameter}}", [$controller, 'destroy'])->name("$resource.destroy");
        }

        $singletons = [
            'about' => [AboutController::class, 'about.edit', 'about.update'],
            'contact' => [ContactController::class, 'contact.edit', 'contact.update'],
            'meta-data' => [MetaDataController::class, 'meta_data.index', 'meta_data.update'],
        ];

        foreach ($singletons as $resource => [$controller, $editRoute, $updateRoute]) {
            Route::get("/$resource", [$controller, 'createOrEdit'])->name($editRoute);
            Route::put("/$resource", [$controller, 'storeOrUpdate'])->name($updateRoute);
        }
    });
});
