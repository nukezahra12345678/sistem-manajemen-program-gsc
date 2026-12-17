<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'laporan_id',
        'section_id',
        'jawaban',
        'catatan_revisi',
    ];

    protected function casts(): array
    {
        return [
            'jawaban' => 'array',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(CareFormSection::class, 'section_id');
    }
}

