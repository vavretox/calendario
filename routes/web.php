<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\TelegramOperationsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', fn () => redirect()->route('login')->withErrors([
    'email' => 'El registro publico esta deshabilitado. Solicita una cuenta al administrador.',
]))->name('register');
Route::post('/register', fn () => redirect()->route('login')->withErrors([
    'email' => 'El registro publico esta deshabilitado. Solicita una cuenta al administrador.',
]));
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/share', [ShareController::class, 'index'])->name('share.index');
    Route::post('/share', [ShareController::class, 'share'])->name('share.store');
    Route::delete('/share/{id}', [ShareController::class, 'remove'])->name('share.remove');

    Route::middleware('admin')->group(function () {
        Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
        Route::post('/usuarios', [UserController::class, 'store'])->name('users.store');
        Route::patch('/usuarios/{user}/telegram', [UserController::class, 'updateTelegram'])->name('users.telegram.update');
        Route::get('/telegram', [TelegramOperationsController::class, 'index'])->name('telegram.index');
        Route::post('/telegram/test', [TelegramOperationsController::class, 'sendTest'])->name('telegram.test');
        Route::post('/telegram/messages', [TelegramOperationsController::class, 'updateMessages'])->name('telegram.messages.update');
    });

    Route::get('/api/events', [CalendarController::class, 'getEvents'])->name('events.index');
    Route::post('/api/events', [CalendarController::class, 'store'])->name('events.store');
    Route::put('/api/events/{event}', [CalendarController::class, 'update'])->name('events.update');
    Route::delete('/api/events/{event}', [CalendarController::class, 'destroy'])->name('events.destroy');
});
