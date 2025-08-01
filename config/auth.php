<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'admin' => [ // Guard untuk admin
            'driver' => 'session',
            'provider' => 'admins', // Merujuk ke provider 'admins' di bawah
        ],
        'pelanggan' => [ // Guard untuk pelanggan
            'driver' => 'session',
            'provider' => 'pelanggans',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // Ini biasanya untuk pengguna biasa, bukan admin
        ],
        'admins' => [ // Provider khusus untuk admin
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // KOREKSI: Pastikan ini merujuk ke model Admin Anda
            //'key' => 'id_user', // KOREKSI PENTING: Tentukan primary key di sini!
        ],
        'pelanggans' => [ // Provider untuk pelanggan
            'driver' => 'eloquent',
            'model' => App\Models\Pelanggan::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets', // Pastikan tabel ini ada di database Anda
            'expire' => 60,
            'throttle' => 60,
        ],
        'admins' => [ // Konfigurasi reset password untuk admin
            'provider' => 'admins',
            'table' => 'password_resets', // Pastikan tabel ini ada di database Anda
            'expire' => 60,
            'throttle' => 60,
        ],
        'pelanggans' => [ // Konfigurasi reset password untuk pelanggan
            'provider' => 'pelanggans',
            'table' => 'password_resets', // Pastikan tabel ini ada di database Anda
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */

    'password_timeout' => 10800,

];