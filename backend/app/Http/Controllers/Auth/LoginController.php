<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Repositories\ActivityLogRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly ActivityLogRepository $logs,
    ) {
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = $this->users->findActiveByUsername($validated['username']);

        if (! $user || ! Hash::check($validated['password'], $user->password_hash)) {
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
