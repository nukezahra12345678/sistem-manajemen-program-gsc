<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nomor_pengajuan',
        'program_id',
        'nama_pemohon',
        'nik',
        'no_kk',
        'no_hp',
        'email',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kota_kabupaten',
        'jawaban_form',
        'status',
        'catatan_publik',
        'catatan_internal',
        'ada_indikasi_duplikat',
        'keterangan_duplikat',
        'diajukan_at',
        'tanggal_selesai',
        'diperiksa_oleh',
    ];

    protected function casts(): array
    {
        return [
            'jawaban_form' => 'array',
            'ada_indikasi_duplikat' => 'boolean',
            'diajukan_at' => 'datetime',
            'tanggal_selesai' => 'date',
        ];
    }

    public function getNomorRegistrasiAttribute(): ?string
    {
        return $this->nomor_pengajuan;
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diperiksa_oleh');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(StatusHistory::class)->orderBy('id', 'asc');
    }

    public function survey(): HasOne
    {
        return $this->hasOne(Survey::class)->latestOfMany();
    }

    public function surveys(): HasMany
    {
        return $this->hasMany(Survey::class);
    }

    public function approval(): HasOne
    {
        return $this->hasOne(Approval::class)->latestOfMany();
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }

    public function implementation(): HasOne
    {
        return $this->hasOne(Implementation::class)->latestOfMany();
    }

    public function implementations(): HasMany
    {
        return $this->hasMany(Implementation::class);
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class);
    }

    public function reviewFlags(): HasMany
    {
        return $this->hasMany(ReviewFlag::class);
    }

    /**
     * Get related applications that share the same NIK, No KK, No HP, or similar address across all programs.
     */
    public function getRelatedApplications(): \Illuminate\Database\Eloquent\Collection
    {
        return static::with('program')
            ->where('id', '!=', $this->id)
            ->where(function ($query) {
                if ($this->nik) {
                    $query->orWhere('nik', $this->nik);
                }
                if ($this->no_kk) {
                    $query->orWhere('no_kk', $this->no_kk);
                }
                if ($this->no_hp) {
                    $cleanHp = preg_replace('/[^0-9]/', '', $this->no_hp);
                    $query->orWhere('no_hp', $this->no_hp)
                          ->orWhere('no_hp', $cleanHp);
                }
                if ($this->alamat && strlen(trim($this->alamat)) > 10) {
                    $cleanAlamat = trim($this->alamat);
                    $query->orWhere('alamat', 'like', '%' . $cleanAlamat . '%');
                }
            })
            ->latest('diajukan_at')
            ->get();
    }
}
