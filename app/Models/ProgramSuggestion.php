<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramSuggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kontak',
        'kategori',
        'judul_program',
        'alasan',
        'status',
        'catatan_admin',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function getNamaDisplayAttribute(): string
    {
        return $this->nama ?: 'Hamba Allah';
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'baru' => [
                'label' => 'Baru',
                'class' => 'bg-blue-100 text-blue-800 border-blue-200',
            ],
            'ditinjau' => [
                'label' => 'Ditinjau',
                'class' => 'bg-amber-100 text-amber-800 border-amber-200',
            ],
            'dipertimbangkan' => [
                'label' => 'Dipertimbangkan',
                'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            ],
            'diarsipkan' => [
                'label' => 'Diarsipkan',
                'class' => 'bg-slate-100 text-slate-700 border-slate-200',
            ],
            default => [
                'label' => ucfirst($this->status),
                'class' => 'bg-slate-100 text-slate-700 border-slate-200',
            ],
        };
    }
}

