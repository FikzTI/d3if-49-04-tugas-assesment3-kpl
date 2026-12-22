<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Repositories\ActivityLogRepository;
use App\Repositories\UserRepository;
use App\Support\RedLab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly ActivityLogRepository $logs,
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = $this->users->findActiveByUsername($validated['username']);

        $credentialsValid = $user !== null
            && Hash::check($validated['password'], $user->password_hash);

        // ==========================================================================
        // [RED-LAB T-06] LOGIN BYPASS - HANYA LOCALHOST (APP_ENV=local)
        // ==========================================================================
        // PENTING: Simulasi SQL Injection login (SRS D-06), hanya untuk localhost
        // dengan data dummy. Saat RED_LAB_ENABLED=true dan query di UserRepository
        // mengembalikan baris user yang valid, sesi login langsung dibuat tanpa
        // memeriksa Hash::check (mis. username "' OR '1'='1' --" / "admin' --").
        //
        // Catatan untuk Blue Team (perbaikan):
        //   Hapus blok override ini; verifikasi password wajib memakai Hash::check
        //   terhadap password_hash (seperti jalur aman di luar guard RedLab).
        // ==========================================================================
        if (RedLab::isEnabled() && $user !== null) {
            $credentialsValid = true;
        }
        // [/RED-LAB T-06]

        if (! $user || ! $credentialsValid) {
            $this->logs->record(null, 'login', 'login', ActivityLogRepository::FAILED);

            return response()->json([
                'message' => 'Username atau password tidak valid.',
            ], 401);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        $this->logs->record($user->id, 'login', 'login', ActivityLogRepository::SUCCESS);

        return response()->json([
            'message' => 'Login berhasil.',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'role' => $user->role,
            ],
        ]);
    }

    public function destroy(Request $request)
    {
        $userId = $request->user()?->id;

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $this->logs->record($userId, 'logout', 'logout', ActivityLogRepository::SUCCESS);

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }
}
