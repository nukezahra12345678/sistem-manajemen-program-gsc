<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FormField extends Model
{
    use HasFactory;

    protected $fillable = [
        'program_id',
        'nama_field',
        'label',
        'tipe',
        'opsi',
        'wajib',
        'bantuan_teks',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'opsi' => 'array',
            'wajib' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
