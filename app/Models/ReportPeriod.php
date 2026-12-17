<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'bulan',
        'tahun',
        'tgl_buka',
        'tgl_tutup',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_buka' => 'date',
            'tgl_tutup' => 'date',
            'bulan' => 'integer',
            'tahun' => 'integer',
        ];
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'period_id');
    }

    public function isOpen(): bool
    {
        if ($this->status !== 'buka') {
            return false;
        }

        $today = Carbon::today();
        return $today->gte($this->tgl_buka) && $today->lte($this->tgl_tutup);
    }

    /**
     * Dapatkan periode pelaporan yang sedang aktif dibuka saat ini.
     */
    public static function getActivePeriod(): ?self
    {
        return static::where('status', 'buka')
            ->whereDate('tgl_buka', '<=', Carbon::today())
            ->whereDate('tgl_tutup', '>=', Carbon::today())
            ->latest('id')
            ->first();
    }

    /**
     * Buat slot laporan kosong untuk seluruh anak asuh yang berstatus aktif.
     */
    public function generateSlotsForActiveChildren(): int
    {
        $activeChildren = AnakAsuh::where('status', 'aktif')->get();
        $templateA = CareFormTemplate::getActiveFor('A');
        $templateB = CareFormTemplate::getActiveFor('B');

        $created = 0;
        foreach ($activeChildren as $anak) {
            $template = $anak->tipe === 'A' ? $templateA : $templateB;
            $laporan = Laporan::firstOrCreate(
                [
                    'period_id' => $this->id,
                    'anak_asuh_id' => $anak->id,
                ],
                [
                    'template_id' => $template?->id,
                    'status' => 'belum_diisi',
                ]
            );

            if ($laporan->wasRecentlyCreated) {
                $created++;
            }
        }

        return $created;
    }
}

