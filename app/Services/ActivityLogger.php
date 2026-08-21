<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log(
        string $action,
        string $description,
        ?string $module = null,
        ?Model $subject = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): ActivityLog {

        return ActivityLog::create([
            'user_id' => Auth::id(),

            'action' => $action,

            'module' => $module,

            'description' => $description,

            'subject_type' => $subject?->getMorphClass(),

            'subject_id' => $subject?->getKey(),

            'old_values' => $oldValues,

            'new_values' => $newValues,

            'ip_address' => Request::ip(),

            'user_agent' => Request::userAgent(),

            'url' => Request::fullUrl(),

            'method' => Request::method(),
        ]);
    }
}