<?php

/*
|--------------------------------------------------------------------------
| Red Lab Configuration (SQL Injection Simulation)
|--------------------------------------------------------------------------
|
| Titik uji SQL Injection di App\Repositories\UserRepository dan
| App\Repositories\StudentRepository hanya boleh aktif bila:
|   1. RED_LAB_ENABLED=true
|   2. APP_ENV=local
|   3. Host request ada di RED_LAB_ALLOWED_HOSTS (default: localhost / loopback)
|
| Di luar kondisi tersebut, Repository otomatis memakai query aman
| (Eloquent + parameter binding).
|
*/

return [

    'enabled' => filter_var(env('RED_LAB_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

    'allowed_hosts' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('RED_LAB_ALLOWED_HOSTS', 'localhost,127.0.0.1,::1'))
    ))),

];
