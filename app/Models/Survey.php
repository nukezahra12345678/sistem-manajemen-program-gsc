<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Survey extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'petugas_id',
        'jadwal_survei',
        'tanggal_survei',
        'status',
        'hasil',
        'rekomendasi',
        'skor_kelayakan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_survei' => 'datetime',
            'tanggal_survei' => 'datetime',
            'skor_kelayakan' => 'integer',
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

    public function photos(): HasMany
    {
        return $this->hasMany(SurveyPhoto::class);
    }
}
