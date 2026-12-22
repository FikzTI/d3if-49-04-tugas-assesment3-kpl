<?php

namespace App\Repositories;

use App\Models\User;
use App\Support\RedLab;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya tempat query autentikasi ke tabel `users`.
 * Titik isolasi #1 untuk branch red-lab.
 *
 * - Di luar localhost / APP_ENV != local : Eloquent (parameter ter-binding, AMAN).
 * - Di localhost dengan RED_LAB_ENABLED=true : simulasi SQLi terkendali (lihat blok RED-LAB di bawah).
 */
class UserRepository
{
    public function findActiveByUsername(string $username): ?User
    {
        if (! RedLab::isEnabled()) {
            // === BASELINE AMAN (Blue Team) ===
            return User::query()
                ->where('username', $username)
                ->where('is_active', true)
                ->first();
        }

        // ==========================================================================
        // [RED-LAB SQLi TEST POINT #1] LOGIN - USERNAME LOOKUP
        // ==========================================================================
        // PENTING: Hanya untuk simulasi di localhost (data dummy, SRS D-06).
        // JANGAN pernah menyalin pola ini ke staging/production.
        //
        // Sengaja rentan: nilai $username dari input user disisipkan langsung ke
        // string SQL. Guard RedLab::isEnabled() di atas membatasi eksekusi hanya
        // saat APP_ENV=local dan host loopback (localhost/127.0.0.1/::1).
        //
        // Catatan untuk Blue Team (perbaikan):
        //   Ganti blok ini dengan query Eloquent parameter ter-binding seperti pada
        //   jalur aman di atas (where('username', $username) memakai PDO binding).
        //
        // Catatan untuk Red Team (uji lokal):
        //   - Error-based : username = '            -> QueryException (detail SQL)
        //   - Boolean/comment : admin' --            -> mengembalikan baris admin
        //   - Time-based  : ' OR pg_sleep(2) IS NULL-- (PostgreSQL)
        //   Password tetap diverifikasi Hash::check() di LoginController, sehingga
        //   bypass login penuh membutuhkan payload UNION yang memalsukan password_hash
        //   (dibatasi validasi max:50 pada username).
        // ==========================================================================
        $sql = "SELECT id, username, password_hash, role, is_active, created_at
                FROM users
                WHERE username = '{$username}' AND is_active = true
                LIMIT 1";

        $row = DB::selectOne($sql);

        if ($row === null) {
            return null;
        }

        return (new User)->newFromBuilder((array) $row);
        // ==========================================================================
        // [/RED-LAB SQLi TEST POINT #1]
        // ==========================================================================
    }
}
