# Red Lab Handoff — Student Information System (Group B)

Dokumen ini untuk serah terima Red Team → Blue Team. **Hanya untuk lingkungan
localhost dengan data dummy (SRS D-06). Jangan diterapkan ke staging/production.**

## Ringkasan

Baseline backend & frontend sama dengan branch `red-lab-frontend` (safe baseline,
kontrak `api-contract-v0.2.md`). Perbedaan `red-lab` hanya pada dua file Repository
yang berisi titik uji SQL Injection:

| # | File | Method | Input rentan | Fitur |
|---|---|---|---|---|
| 1 | `app/Repositories/UserRepository.php` | `findActiveByUsername()` | `username` | Login |
| 2 | `app/Repositories/StudentRepository.php` | `search()` | query `q` | Pencarian mahasiswa |

Cari penanda `[RED-LAB SQLi TEST POINT #1]` / `#2` beserta blok penutup
`[/RED-LAB SQLi TEST POINT #n]` di dalam file tersebut.

## Guard lokal (`app/Support/RedLab.php` + `config/red-lab.php`)

Jalur rentan **hanya** dieksekusi jika semua syarat berikut terpenuhi:

1. `RED_LAB_ENABLED=true` (default, ada di `.env` / `.env.example`)
2. `APP_ENV=local`
3. Host request ada di `RED_LAB_ALLOWED_HOSTS` (default `localhost,127.0.0.1,::1`)

Di luar kondisi itu, Repository otomatis menjalankan query Eloquent aman
(parameter ter-binding). Matikan simulasi dengan `RED_LAB_ENABLED=false`.

## Cara Blue Team memperbaiki

Ganti blok `[RED-LAB SQLi TEST POINT #n] ... [/RED-LAB SQLi TEST POINT #n]`
dengan jalur aman (Eloquent + parameter binding) yang sudah tersedia tepat di atas
blok tersebut pada masing-masing Repository — atau salin versi dari branch
`red-lab-frontend`. Controller, route, migrasi, dan frontend tidak perlu diubah.

## Catatan uji lokal (PostgreSQL)

- Login (`POST /api/login`, `username` max 50 karakter):
  - error-based: `'`
  - komentar: `admin' --`
  - time-based: `' OR pg_sleep(2) IS NULL--`
  - Password tetap diverifikasi `Hash::check()` di controller, sehingga bypass
    penuh butuh payload UNION yang memalsukan `password_hash` (terbatas max 50).
- Pencarian (`GET /api/students?q=...`, max 100 karakter, 5 kolom SELECT):
  - `%' OR '1'='1 --`
  - `%' UNION SELECT 999,'NIM','Nama','Prodi',1 --`
  - `%' AND pg_sleep(2) IS NULL --`
- Semua data di database adalah dummy: `users` (admin/admin123, operator/operator123),
  10 baris `mahasiswa`, dan log aktivitas hasil seeder.
