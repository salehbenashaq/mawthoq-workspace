<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Ownership holding window (Chapter 8)
    |--------------------------------------------------------------------------
    |
    | The approved range is 24..72 hours. The value actually applied to a new
    | transaction comes from the `settings` table so the authority dashboard
    | can change it without a deployment; these values are the hard bounds.
    |
    */

    'holding' => [
        'min_hours' => 24,
        'max_hours' => 72,
        'default_hours' => (int) env('MAWTHOQ_HOLDING_HOURS', 72),
    ],

    /*
    |--------------------------------------------------------------------------
    | Public IMEI lookup protection (Chapter 6.4)
    |--------------------------------------------------------------------------
    */

    'imei_check' => [
        'attempts_per_minute' => (int) env('MAWTHOQ_IMEI_CHECK_PER_MINUTE', 10),
        'decay_minutes' => 1,
    ],

    /*
    |--------------------------------------------------------------------------
    | Bootstrap authority account (DatabaseSeeder)
    |--------------------------------------------------------------------------
    |
    | The password has no default on purpose: seeding fails unless a strong
    | value is supplied through the environment, so no shipped deployment can
    | start with a well-known administrator password.
    |
    */

    'authority' => [
        'email' => env('MAWTHOQ_ADMIN_EMAIL', 'admin@mawthoq.local'),
        'password' => env('MAWTHOQ_ADMIN_PASSWORD'),
        'password_min_length' => 12,
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication throttling (Chapter 16.1)
    |--------------------------------------------------------------------------
    */

    'auth' => [
        'login_attempts_per_minute' => 5,
        'register_attempts_per_minute' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | Private document directories (Chapter 16.4)
    |--------------------------------------------------------------------------
    |
    | Everything here lives on the private `local` disk (storage/app) and is
    | never exposed through the public web root.
    |
    */

    'documents' => [
        'identity' => 'identity-documents',
        'shop' => 'shop-documents',
        'theft_evidence' => 'theft-evidence',
        'contracts' => 'contracts',
    ],

];
