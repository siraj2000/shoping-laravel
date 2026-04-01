<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(
        Request $request,
        string $actionType,
        string $entityType,
        int|string|null $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        ActivityLog::query()->create([
            'actor_user_id' => optional($request->user())->id,
            'action_type' => $actionType,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    public function logModelChange(
        Request $request,
        string $actionType,
        Model $model,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        $this->log(
            $request,
            $actionType,
            $model::class,
            $model->getKey(),
            $oldValues,
            $newValues
        );
    }
}
