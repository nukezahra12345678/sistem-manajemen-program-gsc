<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CareFormTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tipe',
        'versi',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function sections(): HasMany
    {
        return $this->hasMany(CareFormSection::class, 'template_id')->orderBy('urutan');
    }

    public function publicSections(): HasMany
    {
        return $this->hasMany(CareFormSection::class, 'template_id')
            ->where('tampil_ke_donatur', true)
            ->orderBy('urutan');
    }

    public static function getActiveFor(string $tipe): ?self
    {
        return static::with(['sections.fields'])
            ->where('tipe', $tipe)
            ->where('is_active', true)
            ->latest('id')
            ->first();
    }
}

