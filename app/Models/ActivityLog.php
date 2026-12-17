<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'aksi',
        'subject_type',
        'subject_id',
        'deskripsi',
        'data_lama',
        'data_baru',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'data_lama' => 'array',
            'data_baru' => 'array',
            'created_at' => 'datetime',
            'subject_id' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Convenient wrapper to record activity.
     */
    public static function record(
        string $aksi,
        ?Model $subject = null,
        ?string $deskripsi = null,
        ?array $dataLama = null,
        ?array $dataBaru = null
    ): self {
        return \App\Services\ActivityLogger::log($aksi, $subject, $deskripsi, $dataLama, $dataBaru);
    }
}
