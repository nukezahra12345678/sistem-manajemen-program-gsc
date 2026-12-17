<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'requirement_id',
        'jenis_dokumen',
        'file_path',
        'nama_asli',
        'mime_type',
        'ukuran_kb',
        'status',
        'catatan',
        'diperiksa_oleh',
        'diperiksa_at',
    ];

    protected function casts(): array
    {
        return [
            'ukuran_kb' => 'integer',
            'diperiksa_at' => 'datetime',
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(ProgramRequirement::class, 'requirement_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diperiksa_oleh');
    }
}
