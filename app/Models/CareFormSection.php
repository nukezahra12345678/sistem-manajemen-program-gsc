<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CareFormSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'kode',
        'judul',
        'deskripsi',
        'urutan',
        'tampil_ke_donatur',
    ];

    protected function casts(): array
    {
        return [
            'tampil_ke_donatur' => 'boolean',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CareFormTemplate::class, 'template_id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(CareFormField::class, 'section_id')->orderBy('urutan');
    }

    public function publicFields(): HasMany
    {
        return $this->hasMany(CareFormField::class, 'section_id')
            ->where('tampil_ke_donatur', true)
            ->orderBy('urutan');
    }
}

