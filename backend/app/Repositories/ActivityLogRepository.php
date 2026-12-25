<?php

namespace App\Repositories;

use App\Models\ActivityLog;
use Illuminate\Support\Collection;

class ActivityLogRepository
{
    public const SUCCESS = 'SUCCESS';
    public const FAILED = 'FAILED';
    public const DENIED = 'DENIED';

    public function record(?int $userId, string $action, string $feature, string $status): void
    {
        ActivityLog::query()->create([
            'user_id' => $userId,
            'action' => $action,
            'feature' => $feature,
            'status' => $status,
            'created_at' => now(),
        ]);
    }

    public function latest(int $limit = 100): Collection
    {
        return ActivityLog::query()
            ->leftJoin('users', 'users.id', '=', 'activity_logs.user_id')
            ->orderByDesc('activity_logs.created_at')
            ->orderByDesc('activity_logs.id')
            ->limit($limit)
            ->get([
                'activity_logs.id',
                'activity_logs.created_at',
                'users.username',
                'activity_logs.action',
                'activity_logs.feature',
                'activity_logs.status',
            ]);
    }
}
