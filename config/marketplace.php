<?php

return [
    // Vercel Blob read-write token. When set, catalog, categories and orders
    // are stored as JSON documents in a private Blob store; otherwise in local files.
    'blob_token' => env('BLOB_READ_WRITE_TOKEN'),

    'data_path' => env('MARKETPLACE_DATA_PATH', storage_path('app/data')),

    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        // bcrypt hash of the admin password. Locally, without it, the password is "password".
        'password_hash' => env('ADMIN_PASSWORD_HASH'),
    ],
];
