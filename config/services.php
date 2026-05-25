<?php

return [
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
        'admin_email' => env('GOOGLE_WORKSPACE_ADMIN_EMAIL'),
        'service_account_credentials' => env('GOOGLE_SERVICE_ACCOUNT_CREDENTIALS'),
        'delegated_admin' => env('GOOGLE_DELEGATED_ADMIN'),
    ],
];
