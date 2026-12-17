<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CareFormField extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_id',
        'kode',
        'label',
        'tipe_input',
        'opsi',
        'wajib',
        'petunjuk',
        'urutan',
        'tampil_ke_donatur',
    ];

    protected function casts(): array
    {
        return [
            'opsi' => 'array',
            'wajib' => 'boolean',
            'tampil_ke_donatur' => 'boolean',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(CareFormSection::class, 'section_id');
    }
}

