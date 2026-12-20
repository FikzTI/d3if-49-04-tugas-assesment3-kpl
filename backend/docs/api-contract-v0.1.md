

\# Student Information System

\## Backend API Contract v0.1



Status: Draft

Backend: Laravel 13

Database: PostgreSQL

Project: Advanced SQL Injection - Group B



\### 1. Authentication



| Method | Endpoint | Access |

|---|---|---|

| GET | /login | Guest |

| POST | /login | Guest |

| POST | /logout | Authenticated |



POST /login



Request:

\- username

\- password



Behavior:

\- Memeriksa kredensial pengguna.

\- Membuat session jika berhasil.

\- Menolak kredensial yang tidak valid dengan pesan umum.



POST /logout



Behavior:

\- Mengakhiri session.

\- Menginvalidasi session lama.



\### 2. Dashboard



GET /dashboard



Access: Authenticated



Behavior:

\- Menampilkan jumlah mahasiswa.

\- Menampilkan informasi dasar pengguna.



\### 3. Student



GET /students?q={keyword}



Access: Authenticated



Behavior:

\- Mencari berdasarkan NIM atau nama.

\- Mengembalikan hasil pencarian.

\- Menangani hasil kosong.



GET /students/{id}



Access: Authenticated



Behavior:

\- Mengambil detail mahasiswa.

\- Memeriksa hak akses.



\### 4. Activity Logs



GET /admin/activity-logs



Access: ADMIN



Behavior:

\- Mengambil ringkasan aktivitas.

\- Tidak menampilkan password atau data sensitif.



\### 5. Role



ADMIN:

\- Dapat menggunakan fitur Operator.

\- Dapat melihat activity logs.



OPERATOR:

\- Dapat melihat dashboard.

\- Dapat mencari mahasiswa.

\- Dapat melihat detail mahasiswa.



\### 6. Security Requirements



\- Autentikasi dilakukan di backend.

\- Password menggunakan hashing.

\- Session dikelola backend.

\- Kontrol akses dilakukan backend.

\- Pesan error tidak membocorkan informasi database.

\- Input divalidasi di server.

\- Red Lab hanya berjalan di localhost atau jaringan virtual tertutup.



\### 7. Status



Draft menunggu review:

\- Frontend Developer: Naufal

\- Project Lead: Rian

\- Database Engineer: Yusup



