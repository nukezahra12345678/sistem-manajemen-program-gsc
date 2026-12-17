<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sponsorship extends Model
{
    use HasFactory;

    protected $fillable = [
        'donatur_id',
        'anak_asuh_id',
        'nominal_bulanan',
        'tgl_mulai',
        'tgl_selesai',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nominal_bulanan' => 'decimal:2',
            'tgl_mulai' => 'date',
            'tgl_selesai' => 'date',
        ];
    }

    public function donatur(): BelongsTo
    {
        return $this->belongsTo(Donatur::class);
    }

    public function anakAsuh(): BelongsTo
    {
        return $this->belongsTo(AnakAsuh::class);
    }
}

