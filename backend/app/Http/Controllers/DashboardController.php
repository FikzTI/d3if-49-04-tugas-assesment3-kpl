<?php

namespace App\Http\Controllers;

use App\Repositories\ActivityLogRepository;
use App\Repositories\StudentRepository;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly StudentRepository $students,
        private readonly ActivityLogRepository $logs,
    ) {
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $this->logs->record($user->id, 'view', 'dashboard', ActivityLogRepository::SUCCESS);

        return response()->json([
            'data' => [
                'total_students' => $this->students->count(),
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role,
                ],
            ],
        ]);
    }
}
