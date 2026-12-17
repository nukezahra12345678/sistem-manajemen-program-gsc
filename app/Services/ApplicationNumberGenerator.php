<?php

namespace App\Services;

use App\Models\ApplicationCounter;
use App\Models\Program;
use Illuminate\Support\Facades\DB;

class ApplicationNumberGenerator
{
    /**
     * Generate unique application number atomically.
     */
    public function generate(Program $program, ?int $year = null): string
    {
        $year = $year ?? (int) date('Y');

        return DB::transaction(function () use ($program, $year) {
            $counter = ApplicationCounter::where('program_id', $program->id)
                ->where('tahun', $year)
                ->lockForUpdate()
                ->first();

            if (! $counter) {
                $counter = ApplicationCounter::create([
                    'program_id' => $program->id,
                    'tahun' => $year,
                    'terakhir' => 1,
                ]);
                $sequence = 1;
            } else {
                $counter->terakhir += 1;
                $counter->save();
                $sequence = $counter->terakhir;
            }

            $seqFormatted = str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

            return "GSC-{$program->kode}-{$year}-{$seqFormatted}";
        });
    }
}
