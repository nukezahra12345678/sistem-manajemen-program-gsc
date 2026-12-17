<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LaporanFoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'laporan_id',
        'path',
        'caption',
        'urutan',
        'tampil_ke_donatur',
    ];

    protected function casts(): array
    {
        return [
            'tampil_ke_donatur' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    public function getUrlAttribute(): ?string
    {
        if ($this->path && Storage::disk('public')->exists($this->path)) {
            return Storage::disk('public')->url($this->path);
        }
        return null;
    }
}

