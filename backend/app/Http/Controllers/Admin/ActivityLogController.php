<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\ActivityLogRepository;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct(private readonly ActivityLogRepository $logs)
    {
    }

    public function index(Request $request)
    {
        $rows = $this->logs->latest();

        $this->logs->record($request->user()->id, 'view', 'admin.activity-logs', ActivityLogRepository::SUCCESS);

        return response()->json([
            'data' => $rows,
        ]);
    }
}
