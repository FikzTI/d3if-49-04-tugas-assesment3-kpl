<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo (data fiktif untuk lab lokal). Idempoten: aman dijalankan berulang.
        $admin = User::query()->updateOrCreate(
            ['username' => 'admin'],
            [
                'password_hash' => Hash::make('admin123'),
                'role' => 'ADMIN',
                'is_active' => true,
            ],
        );

        $operator = User::query()->updateOrCreate(
            ['username' => 'operator'],
            [
                'password_hash' => Hash::make('operator123'),
                'role' => 'OPERATOR',
                'is_active' => true,
            ],
        );

        $students = [
            ['6706220001', 'Ayu Lestari', 'D3 Teknologi Informasi', 5],
            ['6706220002', 'Budi Santoso', 'D3 Teknologi Informasi', 5],
            ['6706220003', 'Citra Dewi', 'D3 Sistem Informasi', 3],
            ['6706220004', 'Dimas Pratama', 'D3 Teknologi Komputer', 3],
            ['6706220005', 'Eka Putri', 'D3 Teknologi Informasi', 1],
            ['6706220006', 'Fajar Nugroho', 'D3 Sistem Informasi', 5],
            ['6706220007', 'Gita Permata', 'D3 Teknologi Komputer', 1],
            ['6706220008', 'Hendra Wijaya', 'D3 Teknologi Informasi', 3],
            ['6706220009', 'Indah Sari', 'D3 Sistem Informasi', 1],
            ['6706220010', 'Joko Susilo', 'D3 Teknologi Komputer', 5],
        ];

        foreach ($students as [$nim, $nama, $prodi, $semester]) {
            Mahasiswa::query()->updateOrCreate(
                ['nim' => $nim],
                [
                    'nama' => $nama,
                    'program_studi' => $prodi,
                    'semester' => $semester,
                ],
            );
        }

        if (ActivityLog::query()->exists()) {
            return;
        }

        $logs = [
            [$admin->id, 'login', 'login', 'SUCCESS', '2026-12-21 08:01:12'],
            [$admin->id, 'search', 'students.search', 'SUCCESS', '2026-12-21 08:03:40'],
            [null, 'login', 'login', 'FAILED', '2026-12-21 08:10:05'],
            [$operator->id, 'login', 'login', 'SUCCESS', '2026-12-21 08:15:22'],
            [$operator->id, 'denied', 'admin.activity-logs', 'DENIED', '2026-12-21 08:20:31'],
            [$operator->id, 'logout', 'logout', 'SUCCESS', '2026-12-21 08:30:00'],
        ];

        foreach ($logs as [$userId, $action, $feature, $status, $at]) {
            ActivityLog::query()->create([
                'user_id' => $userId,
                'action' => $action,
                'feature' => $feature,
                'status' => $status,
                'created_at' => $at,
            ]);
        }
    }
}
