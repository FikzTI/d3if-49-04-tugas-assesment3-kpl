<?php

namespace App\Support;

/**
 * Guard untuk titik uji SQL Injection Red Lab.
 *
 * Simulasi SQLi HANYA boleh berjalan di lingkungan lokal (localhost/loopback)
 * dengan data dummy. Bila guard ini mengembalikan false, Repository akan
 * memakai jalur query aman (parameter ter-binding).
 */
class RedLab
{
    public static function isEnabled(): bool
    {
        if (! config('red-lab.enabled', true)) {
            return false;
        }

        // Wajib APP_ENV=local (tidak aktif di staging/production).
        if (! app()->environment('local')) {
            return false;
        }

        // Di CLI (tinker/seeder) tidak ada request HTTP yang bisa diuji.
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return false;
        }

        if (! app()->bound('request')) {
            return false;
        }

        $host = strtolower(request()->getHost());

        return in_array($host, (array) config('red-lab.allowed_hosts', []), true);
    }
}
