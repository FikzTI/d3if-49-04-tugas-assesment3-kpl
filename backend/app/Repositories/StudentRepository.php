<?php

namespace App\Repositories;

use App\Models\Mahasiswa;
use App\Support\RedLab;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Satu-satunya tempat query ke tabel `mahasiswa`.
 * Titik isolasi #2 untuk branch red-lab.
 *
 * - Di luar localhost / APP_ENV != local : Eloquent (parameter ter-binding, AMAN).
 * - Di localhost dengan RED_LAB_ENABLED=true : simulasi SQLi terkendali (lihat blok RED-LAB di bawah).
 */
class StudentRepository
{
    private const COLUMNS = ['id', 'nim', 'nama', 'program_studi', 'semester'];

    public function search(?string $keyword): Collection
    {
        if (! RedLab::isEnabled()) {
            // === BASELINE AMAN (Blue Team) ===
            $query = Mahasiswa::query()->select(self::COLUMNS)->orderBy('nim');

            $keyword = trim((string) $keyword);

            if ($keyword !== '') {
                $like = '%'.addcslashes($keyword, '\\%_').'%';

                $query->where(function ($q) use ($like) {
                    $q->where('nim', 'ilike', $like)
                        ->orWhere('nama', 'ilike', $like);
                });
            }

            return $query->get();
        }

        // ==========================================================================
        // [RED-LAB SQLi TEST POINT #2] PENCARIAN MAHASISWA - KEYWORD q
        // ==========================================================================
        // PENTING: Hanya untuk simulasi di localhost (data dummy, SRS D-06).
        // JANGAN pernah menyalin pola ini ke staging/production.
        //
        // Sengaja rentan: nilai $keyword dari query string ?q= disisipkan langsung
        // ke string SQL. Guard RedLab::isEnabled() di atas membatasi eksekusi hanya
        // saat APP_ENV=local dan host loopback (localhost/127.0.0.1/::1).
        //
        // Catatan untuk Blue Team (perbaikan):
        //   Ganti blok ini dengan query Eloquent parameter ter-binding + escaping
        //   wildcard LIKE seperti pada jalur aman di atas.
        //
        // Catatan untuk Red Team (uji lokal, PostgreSQL, panjang q maks 100):
        //   - Semua data    : q=%' OR '1'='1 --
        //   - Error-based   : q='                    -> QueryException (detail SQL)
        //   - UNION-based   : q=%' UNION SELECT 999,'NIM','Nama','Prodi',1 --
        //   - Time-based    : q=%' AND pg_sleep(2) IS NULL --
        //   Kolom SELECT: id, nim, nama, program_studi, semester (5 kolom).
        // ==========================================================================
        $keyword = trim((string) $keyword);

        $sql = 'SELECT id, nim, nama, program_studi, semester FROM mahasiswa';

        if ($keyword !== '') {
            $sql .= " WHERE nim ILIKE '%{$keyword}%' OR nama ILIKE '%{$keyword}%'";
        }

        $sql .= ' ORDER BY nim';

        $rows = DB::select($sql);

        return Mahasiswa::hydrate(array_map(static fn ($row): array => (array) $row, $rows));
        // ==========================================================================
        // [/RED-LAB SQLi TEST POINT #2]
        // ==========================================================================
    }

    public function findById(int $id): ?Mahasiswa
    {
        return Mahasiswa::query()->select(self::COLUMNS)->find($id);
    }

    public function count(): int
    {
        return Mahasiswa::query()->count();
    }
}
