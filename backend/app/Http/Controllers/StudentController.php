<?php

namespace App\Http\Controllers;

use App\Repositories\ActivityLogRepository;
use App\Repositories\StudentRepository;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(
        private readonly StudentRepository $students,
        private readonly ActivityLogRepository $logs,
    ) {
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $rows = $this->students->search($validated['q'] ?? null);

        $this->logs->record($request->user()->id, 'search', 'students.search', ActivityLogRepository::SUCCESS);

        return response()->json([
            'data' => $rows,
        ]);
    }

    public function show(Request $request, string $id)
    {
        $student = ctype_digit($id) ? $this->students->findById((int) $id) : null;

        if (! $student) {
            $this->logs->record($request->user()->id, 'detail', 'students.detail', ActivityLogRepository::FAILED);

            return response()->json([
                'message' => 'Data tidak ditemukan.',
            ], 404);
        }

        $this->logs->record($request->user()->id, 'detail', 'students.detail', ActivityLogRepository::SUCCESS);

        return response()->json([
            'data' => $student,
        ]);
    }
}
