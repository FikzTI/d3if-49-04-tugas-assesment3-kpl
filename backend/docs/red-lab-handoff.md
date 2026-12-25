# Red Lab Handoff — Student Information System (Group B)

Dokumen ini untuk serah terima Red Team → Blue Team. **Hanya untuk lingkungan
localhost dengan data dummy (SRS D-06). Jangan diterapkan ke staging/production.**

## Ringkasan

Baseline backend & frontend sama dengan branch `red-lab-frontend` (safe baseline,
kontrak `api-contract-v0.2.md`). Perbedaan `red-lab` hanya pada dua file Repository
yang berisi titik uji SQL Injection:

| # | File | Method | Input rentan | Fitur | Test case |
|---|---|---|---|---|---|
| 1 | `app/Repositories/UserRepository.php` | `findActiveByUsername()` | `username` | Login | T-06 |
| 2 | `app/Repositories/StudentRepository.php` | `search()` | query `q` | Pencarian mahasiswa | T-07 |

Karena `Hash::check()` tidak mungkin lolos dari SQLi pada kolom `username`, jalur
login simulasi juga memiliki override di `app/Http/Controllers/Auth/LoginController.php`
(penanda `[RED-LAB T-06]`): bila `RedLab::isEnabled()` dan query mengembalikan baris
user valid, sesi login langsung dibuat.

Cari penanda `[RED-LAB SQLi TEST POINT #1]`, `#2`, dan `[RED-LAB T-06]` beserta
blok penutup masing-masing di dalam file tersebut.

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
blok tersebut pada masing-masing Repository, dan hapus blok `[RED-LAB T-06]` di
`LoginController` (kembalikan ke verifikasi `Hash::check()` wajib) — atau salin versi
dari branch `red-lab-frontend`. Route, migrasi, dan frontend tidak perlu diubah.

## Catatan uji lokal (PostgreSQL)

- Login (`POST /api/login`, `username` max 50 karakter):
  - **T-06 bypass**: username `' OR '1'='1' --` atau `admin' --` dengan password
    bebas → query mengembalikan baris user valid dan sesi login langsung dibuat.
  - error-based: `'`
  - time-based: `' OR pg_sleep(2) IS NULL--`
  - Catatan: di mode Red Lab, password tidak lagi menentukan selama query
    mengembalikan user aktif (perilaku sengaja untuk simulasi T-06; di luar guard
    `RedLab::isEnabled()` verifikasi `Hash::check()` tetap wajib).
- Pencarian (`GET /api/students?q=...`, max 100 karakter, 5 kolom SELECT):
  - **T-07**: `%' OR '1'='1 --` (semua data), UNION, error-based, time-based di bawah.
  - `%' OR '1'='1 --`
  - `%' UNION SELECT 999,'NIM','Nama','Prodi',1 --`
  - `%' AND pg_sleep(2) IS NULL --`
- Semua data di database adalah dummy: `users` (admin/admin123, operator/operator123),
  10 baris `mahasiswa`, dan log aktivitas hasil seeder.
