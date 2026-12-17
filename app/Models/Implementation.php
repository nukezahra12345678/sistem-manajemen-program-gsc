<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Implementation extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'petugas_id',
        'jadwal_pelaksanaan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'nilai_rencana',
        'nilai_realisasi',
        'laporan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_pelaksanaan' => 'date',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'nilai_rencana' => 'decimal:2',
            'nilai_realisasi' => 'decimal:2',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ImplementationDocument::class);
    }
}
