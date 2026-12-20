<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $user = User::query()
            ->where('username', $validated['username'])
            ->where('is_active', true)
            ->first();

        if (
            !$user ||
            !Hash::check($validated['password'], $user->password_hash)
        ) {
            return response()->json([
                'message' => 'Username atau password tidak valid.',
            ], 401);
        }

        Auth::guard('web')->login($user);

        // Mengganti session ID setelah login.
        $request->session()->regenerate();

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
        Auth::guard('web')->logout();

        // Mengakhiri session lama.
        $request->session()->invalidate();

        // Membuat token CSRF baru.
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }
}
