<?php

use App\Http\Middleware\EnsureUserIsAdministrador;
use App\Console\Commands\ListTelegramChats;
use App\Console\Commands\SendTelegramEventReminders;
use App\Console\Commands\SendTelegramTestMessage;
use App\Console\Commands\TelegramBotInfo;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        ListTelegramChats::class,
        SendTelegramEventReminders::class,
        SendTelegramTestMessage::class,
        TelegramBotInfo::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdministrador::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
