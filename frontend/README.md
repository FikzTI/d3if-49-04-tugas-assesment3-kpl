# Frontend Red Lab - Naufal

Pakai HTML + CSS + JS biasa. Tidak butuh npm/composer.

## Cara jalanin
1. Buka folder `frontend` di VS Code
2. Klik kanan `login.html` -> **Open with Live Server** (port harus **5500**, sesuai CORS backend)
3. Buka lewat `http://localhost:5500` (bukan 127.0.0.1)

## Mode mock (default)
`js/config.js` -> `USE_MOCK: true`. Backend tidak perlu nyala.
Akun dummy: `admin / admin123` (ADMIN), `operator / operator123` (OPERATOR).

## Pindah ke backend asli
1. Jalankan backend (`php artisan serve`, port 8000)
2. `js/config.js` sudah `USE_MOCK: false` dan otomatis memilih host API sesuai
   host halaman (`localhost` atau `127.0.0.1`) agar cookie Sanctum/CSRF cocok.
   Semua script/CSS memakai query `?v=redlab2`; bila browser masih memegang cache
   lama, lakukan hard reload (`Ctrl+Shift+R`) sekali.
3. Backend `.env` harus memuat `SANCTUM_STATEFUL_DOMAINS` dan `CORS_ALLOWED_ORIGINS`
   untuk host yang dipakai (`localhost:5500,127.0.0.1:5500`).
4. Cocokkan field respons dashboard/students/activity-logs (lihat kontrak v0.2).

## Struktur
- `js/api.js`  : satu-satunya tempat nembak backend (sudah urus CSRF + cookie Sanctum)
- `js/mock.js` : data dummy
- `js/ui.js`   : navbar, pesan status, helper
- `login.html`, `dashboard.html`, `search.html`, `detail.html`, `activity-logs.html`
