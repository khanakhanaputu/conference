<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CMS (admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:8,1')->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::redirect('/', '/admin/dashboard');

        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('account', [Admin\AccountController::class, 'edit'])->name('account.edit');
        Route::put('account', [Admin\AccountController::class, 'update'])->name('account.update');

        Route::resource('pages', Admin\PageController::class)->except('show');
        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::resource('menu-items', Admin\MenuItemController::class)->except('show');
        Route::resource('speakers', Admin\SpeakerController::class)->except('show');
        Route::resource('important-dates', Admin\ImportantDateController::class)->except('show');
        Route::resource('registration-fees', Admin\RegistrationFeeController::class)->except('show');
        Route::resource('agenda-items', Admin\AgendaItemController::class)->except('show');
        Route::resource('topics', Admin\TopicController::class)->except('show');
        Route::resource('partners', Admin\PartnerController::class)->except('show');
        Route::resource('users', Admin\UserController::class)->except('show');

        Route::resource('messages', Admin\MessageController::class)->only(['index', 'show', 'destroy']);
    });
});

/*
|--------------------------------------------------------------------------
| Situs publik
|--------------------------------------------------------------------------
*/
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/agenda', [SiteController::class, 'agenda'])->name('agenda');
Route::get('/call-for-papers', [SiteController::class, 'callForPapers'])->name('cfp');
Route::get('/speakers', [SiteController::class, 'speakers'])->name('speakers');
Route::get('/registration', [SiteController::class, 'registration'])->name('registration');
Route::get('/news', [SiteController::class, 'news'])->name('news.index');
Route::get('/news/{slug}', [SiteController::class, 'newsShow'])->name('news.show');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'contactSend'])->middleware('throttle:5,1')->name('contact.send');

// Halaman kustom dari CMS (/about, /why-attend, dst). Harus paling akhir.
Route::get('/{slug}', [SiteController::class, 'page'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('page');
