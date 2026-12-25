# Student Information System

## Backend API Contract v0.2

Status: Draft menunggu review (Naufal - Frontend, Rian - Project Lead, Yusup - Database)
Backend: Laravel + Sanctum (mode session cookie) | Database: PostgreSQL | Project: Advanced SQL Injection - Group B

Versi ini adalah **baseline aman**. Titik uji lab (login dan pencarian mahasiswa) hanya dibuat di branch `red-lab` setelah disepakati tim.

## 1. Konvensi

- Base URL: `http://localhost:8000`, semua endpoint di bawah prefix `/api` kecuali disebutkan lain.
- Origin frontend yang diizinkan: `http://localhost:5500` (pakai `localhost`, bukan `127.0.0.1`).
- Semua request: `Accept: application/json`, `credentials: 'include'`.
- Request non-GET: header `X-XSRF-TOKEN` dari cookie `XSRF-TOKEN`.
- Format sukses: `{ "data": ... }`, pesan: `{ "message": "..." }`.

| Status | Arti | Body |
|---|---|---|
| 401 | Belum login / kredensial salah | `{"message": "..."}` |
| 403 | Role tidak berhak | `{"message": "Akses ditolak."}` |
| 404 | Data tidak ditemukan | `{"message": "Data tidak ditemukan."}` |
| 422 | Validasi gagal | `{"message": "...", "errors": {"field": ["..."]}}` |

## 2. Authentication

### GET /sanctum/csrf-cookie
Dipanggil sebelum login. Respons 204, men-set cookie `XSRF-TOKEN` dan cookie sesi.

### POST /api/login (Guest)
Request:
```json
{ "username": "operator", "password": "operator123" }
```
Validasi: keduanya wajib, string, `username` max 50, `password` max 255.

200:
```json
{ "message": "Login berhasil.", "data": { "id": 2, "username": "operator", "role": "OPERATOR" } }
```
401 (pesan umum, tidak membedakan username/password): `{"message": "Username atau password tidak valid."}`
422: validasi gagal.

### POST /api/logout (Authenticated)
200: `{"message": "Logout berhasil."}`. Session diinvalidasi dan token CSRF diganti.

### GET /api/user (Authenticated)
200: `{ "data": { "id": 2, "username": "operator", "role": "OPERATOR" } }`

## 3. Dashboard

### GET /api/dashboard (Authenticated)
200:
```json
{ "data": { "total_students": 10, "user": { "id": 2, "username": "operator", "role": "OPERATOR" } } }
```

## 4. Student

### GET /api/students?q={keyword} (Authenticated)
- `q` opsional, max 100 karakter. Cari pada `nim` atau `nama` (tidak peka huruf besar/kecil, sebagian kata).
- `q` kosong: semua data. Hasil kosong: `{"data": []}` dengan status 200.

200:
```json
{ "data": [ { "id": 1, "nim": "6706220001", "nama": "Ayu Lestari", "program_studi": "D3 Teknologi Informasi", "semester": 5 } ] }
```

### GET /api/students/{id} (Authenticated)
200: `{ "data": { "id": 1, "nim": "...", "nama": "...", "program_studi": "...", "semester": 5 } }`
404: id tidak ada atau bukan angka.

## 5. Activity Logs

### GET /api/admin/activity-logs (ADMIN)
Maksimal 100 entri terbaru. Tidak memuat password atau data sensitif.

200:
```json
{ "data": [ { "id": 17, "created_at": "2026-12-22T02:57:57.000000Z", "username": "admin", "action": "login", "feature": "login", "status": "SUCCESS" } ] }
```
- `username` bernilai `null` jika log tidak terkait user (misalnya login gagal).
- `status`: `SUCCESS`, `FAILED`, `DENIED`.
- `feature`: `login`, `logout`, `dashboard`, `students.search`, `students.detail`, `admin.activity-logs`.
- Penolakan 403 dicatat dengan `action=denied`, `status=DENIED`.

## 6. Role

- ADMIN: semua fitur OPERATOR, ditambah activity logs.
- OPERATOR: dashboard, pencarian, dan detail mahasiswa.

## 7. Security Requirements

- Autentikasi, session, dan kontrol akses dikelola backend.
- Password disimpan sebagai hash (`password_hash`).
- Input divalidasi di server; query memakai parameter ter-binding.
- Pesan error tidak membocorkan informasi database.
- Red Lab hanya berjalan di localhost atau jaringan virtual tertutup.

## 8. Akun Demo (data fiktif)

| Username | Password | Role |
|---|---|---|
| admin | admin123 | ADMIN |
| operator | operator123 | OPERATOR |
