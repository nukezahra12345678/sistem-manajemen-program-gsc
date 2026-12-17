<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log user or system activity into activity_logs table.
     */
    public static function log(
        string $aksi,
        ?Model $subject = null,
        ?string $deskripsi = null,
        ?array $dataLama = null,
        ?array $dataBaru = null,
        ?User $user = null
    ): ActivityLog {
        $currentUser = $user ?? Auth::user();

        return ActivityLog::create([
            'user_id' => $currentUser?->id,
            'aksi' => $aksi,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->getKey(),
            'deskripsi' => $deskripsi,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'user_agent' => Request::header('User-Agent') ?? 'CLI/System',
            'created_at' => now(),
        ]);
    }
}
