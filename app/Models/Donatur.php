<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donatur extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
        'sapaan',
        'no_wa',
        'email',
        'alamat',
        'status',
        'catatan',
    ];

    public function sponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class);
    }

    public function activeSponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class)->where('status', 'aktif');
    }

    public function anakAsuhs(): BelongsToMany
    {
        return $this->belongsToMany(AnakAsuh::class, 'sponsorships')
            ->withPivot(['id', 'nominal_bulanan', 'tgl_mulai', 'tgl_selesai', 'status', 'catatan'])
            ->withTimestamps();
    }

    public function activeAnakAsuhs(): BelongsToMany
    {
        return $this->belongsToMany(AnakAsuh::class, 'sponsorships')
            ->wherePivot('status', 'aktif')
            ->withPivot(['id', 'nominal_bulanan', 'tgl_mulai', 'tgl_selesai', 'status', 'catatan'])
            ->withTimestamps();
    }

    public function getSapaanNamaAttribute(): string
    {
        return trim("{$this->sapaan} {$this->nama}");
    }

    /**
     * Generate unique kode donatur e.g. DNT-0001
     */
    public static function generateKode(): string
    {
        $prefix = 'DNT-';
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

    /**
     * Normalisasi nomor telepon ke format internasional 628...
     */
    public static function normalizePhone(?string $phone): string
    {
        if (!$phone) {
            return '';
        }
        $cleaned = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleaned, '0')) {
            return '62' . substr($cleaned, 1);
        }
        if (!str_starts_with($cleaned, '62')) {
            return '62' . $cleaned;
        }
        return $cleaned;
    }
}

