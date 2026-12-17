<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class AnakAsuh extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kode',
        'nama',
        'tgl_lahir',
        'jenis_kelamin',
        'tipe',
        'foto',
        'sekolah',
        'kelas',
        'wali_nama',
        'wali_hp',
        'wali_hubungan',
        'alamat',
        'status',
        'tgl_masuk',
        'consent_foto',
        'catatan_internal',
    ];

    protected function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
            'tgl_masuk' => 'date',
            'consent_foto' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class);
    }

    public function activeSponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class)->where('status', 'aktif');
    }

    public function donaturs(): BelongsToMany
    {
        return $this->belongsToMany(Donatur::class, 'sponsorships')
            ->withPivot(['id', 'nominal_bulanan', 'tgl_mulai', 'tgl_selesai', 'status', 'catatan'])
            ->withTimestamps();
    }

    public function activeDonaturs(): BelongsToMany
    {
        return $this->belongsToMany(Donatur::class, 'sponsorships')
            ->wherePivot('status', 'aktif')
            ->withPivot(['id', 'nominal_bulanan', 'tgl_mulai', 'tgl_selesai', 'status', 'catatan'])
            ->withTimestamps();
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }

    public function getNamaLengkapAttribute(): string
    {
        return $this->nama;
    }

    public function getTipeLabelAttribute(): string
    {
        return $this->tipe === 'A' ? 'Tipe A (Asrama)' : 'Tipe B (Keluarga)';
    }

    public function getUsiaAttribute(): ?int
    {
        return $this->tgl_lahir ? Carbon::parse($this->tgl_lahir)->age : null;
    }

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return Storage::disk('public')->url($this->foto);
        }
        return null;
    }

    /**
     * Generate unique kode anak asuh e.g. AA-2026-0001
     */
    public static function generateKode(): string
    {
        $year = now()->year;
        $prefix = "AA-{$year}-";
        $last = static::where('kode', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('kode');

        $number = 1;
        if ($last) {
            $parts = explode('-', $last);
            $number = ((int) end($parts)) + 1;
        }

        return sprintf('%s%04d', $prefix, $number);
    }
}

