<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'api_url' => env('TELEGRAM_API_URL', 'https://api.telegram.org'),
        'reminder_minutes' => (int) env('TELEGRAM_REMINDER_MINUTES', 60),
        'reminder_repeat_minutes' => (int) env('TELEGRAM_REMINDER_REPEAT_MINUTES', 10),
        'reminder_stages' => [
            [
                'key' => 'one_hour',
                'label' => '1 hora antes',
                'minutes_before' => 60,
                'template' => "<b>Recordatorio de evento</b>\n\nFalta 1 hora para:\n<b>{titulo}</b>\n\nInicio: {fecha_inicio} {hora_inicio}\nUbicacion: {ubicacion}\n{descripcion}",
            ],
            [
                'key' => 'half_hour',
                'label' => '30 minutos antes',
                'minutes_before' => 30,
                'template' => "<b>Recordatorio de evento</b>\n\nFaltan 30 minutos para:\n<b>{titulo}</b>\n\nInicio: {fecha_inicio} {hora_inicio}\nUbicacion: {ubicacion}\n{descripcion}",
            ],
            [
                'key' => 'ten_minutes',
                'label' => '10 minutos antes',
                'minutes_before' => 10,
                'template' => "<b>Recordatorio urgente</b>\n\nFaltan 10 minutos para:\n<b>{titulo}</b>\n\nInicio: {fecha_inicio} {hora_inicio}\nUbicacion: {ubicacion}",
            ],
            [
                'key' => 'in_progress',
                'label' => 'Evento en curso',
                'minutes_before' => null,
                'template' => "<b>Evento en curso</b>\n\nEl evento ya comenzo:\n<b>{titulo}</b>\n\nInicio: {fecha_inicio} {hora_inicio}\nUbicacion: {ubicacion}",
            ],
        ],
    ],

];
