<?php

use App\Actions\ManageMedia;
use App\Http\Controllers\AppreciationLetterController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicMediaController;
use Illuminate\Support\Facades\Route;

Route::pattern('id', '[0-9]+');
Route::get('/', [HomeController::class, 'index'])->name('home');

// Мероприятия
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{id}', [EventController::class, 'show'])->middleware('auth.session')->name('events.show');

// Новости
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{id}', [NewsController::class, 'show'])->name('news.show');
Route::get('/media/photos/{id}', [PublicMediaController::class, 'photo'])->name('media.photo');
Route::get('/media/news/{id}/{slot}', [PublicMediaController::class, 'news'])->whereIn('slot', array_keys(ManageMedia::NEWS_SLOTS))->name('media.news');

// Авторизация
Route::middleware('guest:web')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::view('/forgot-password', 'auth.password')->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'send'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
});

Route::middleware(['auth:web', 'auth.session'])->group(function () {
    Route::get('/cabinet', [ProfileController::class, 'show'])->name('cabinet');
    Route::get('/cabinet/registrations', [ProfileController::class, 'show'])->name('cabinet.registrations');
    Route::get('/cabinet/letter', [AppreciationLetterController::class, 'own'])->name('letters.own');
    Route::get('/admin/volunteers/{recipient}/letter', [AppreciationLetterController::class, 'selected'])->whereNumber('recipient')->name('letters.selected');
    Route::patch('/cabinet/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/events/{id}/register', [EventController::class, 'register'])->middleware('can:register-for-events')->name('events.register');
    Route::delete('/events/{id}/register', [EventController::class, 'cancel'])->middleware('can:register-for-events')->name('events.cancel');
});

// Прочее
Route::post('/newsletter', fn () => abort(501, 'Рассылка не подключена.'))->name('newsletter.subscribe');
