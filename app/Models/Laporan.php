<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'anak_asuh_id',
        'template_id',
        'status',
        'pengisi_tipe',
        'nama_pengisi',
        'kontak_pengisi',
        'submitted_at',
        'reviewed_by',
        'approved_at',
        'catatan_admin',
        'catatan_untuk_donatur',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(ReportPeriod::class, 'period_id');
    }

    public function anakAsuh(): BelongsTo
    {
        return $this->belongsTo(AnakAsuh::class, 'anak_asuh_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(CareFormTemplate::class, 'template_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(LaporanSection::class, 'laporan_id');
    }

    public function fotos(): HasMany
    {
        return $this->hasMany(LaporanFoto::class, 'laporan_id')->orderBy('urutan');
    }

    public function getPengisiLabelAttribute(): string
    {
        return match ($this->pengisi_tipe) {
            'anak' => 'Anak Asuh Sendiri',
            'wali' => 'Orang Tua / Wali',
            'pembina' => 'Pembina Asrama / Ustadz',
            default => 'Belum Ditentukan',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'belum_diisi' => 'Belum Diisi',
            'draft' => 'Draft Tersimpan',
            'diajukan' => 'Menunggu Review Admin',
            'perlu_revisi' => 'Perlu Revisi / Perbaikan',
            'disetujui' => 'Disetujui & Terkunci',
            default => ucfirst($this->status),
        };
    }

    public function getJawabanArrayAttribute(): array
    {
        $result = [];
        foreach ($this->sections as $sec) {
            if (is_array($sec->jawaban)) {
                $result = array_merge($result, $sec->jawaban);
            }
        }
        return $result;
    }
}

