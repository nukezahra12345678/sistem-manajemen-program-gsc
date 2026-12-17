<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewFlag extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'jenis',
        'ditinjau_oleh',
        'catatan',
        'ditinjau_at',
    ];

    protected function casts(): array
    {
        return [
            'ditinjau_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditinjau_oleh');
    }
}
