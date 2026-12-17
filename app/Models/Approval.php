<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Approval extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'manajer_id',
        'keputusan',
        'skema_bantuan',
        'alasan',
        'nilai_disetujui',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'nilai_disetujui' => 'decimal:2',
            'decided_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manajer_id');
    }
}
