<?php

namespace App\Services;

use App\Models\Application;

class DuplicateDetectionService
{
    /**
     * Check if application parameters match existing records across all programs.
     *
     * @param array $data Input data containing nik, no_kk, no_hp, alamat
     * @param int|null $ignoreApplicationId Current application ID to ignore (if updating)
     * @return array{has_duplicate: bool, notes: ?string, matched_ids: array, is_duplicate: bool, keterangan: ?string, matches: array}
     */
    public function detect(array $data, ?int $ignoreApplicationId = null): array
    {
        $nik = ! empty($data['nik']) ? trim($data['nik']) : null;
        $noKk = ! empty($data['no_kk']) ? trim($data['no_kk']) : null;
        $noHp = ! empty($data['no_hp']) ? trim($data['no_hp']) : null;
        $cleanHp = $noHp ? $this->normalizePhoneNumber($noHp) : null;
        $alamat = ! empty($data['alamat']) ? trim($data['alamat']) : '';

        $query = Application::with('program')
            ->when($ignoreApplicationId, fn ($q) => $q->where('id', '!=', $ignoreApplicationId));

        $matches = [];
        $matchedIds = [];

        // 1. Cek Kesamaan NIK
        if ($nik) {
            $nikMatches = (clone $query)->where('nik', $nik)->get();
            foreach ($nikMatches as $app) {
                $matchedIds[] = $app->id;
                $matches[] = "NIK ({$nik}) sama dengan pengajuan {$app->nomor_pengajuan} - Program {$app->program->nama} ({$app->nama_pemohon})";
            }
        }

        // 2. Cek Kesamaan No KK
        if ($noKk) {
            $kkMatches = (clone $query)->where('no_kk', $noKk)->get();
            foreach ($kkMatches as $app) {
                $matchedIds[] = $app->id;
                $matches[] = "No KK ({$noKk}) sama dengan pengajuan {$app->nomor_pengajuan} - Program {$app->program->nama} ({$app->nama_pemohon})";
            }
        }

        // 3. Cek Kesamaan No HP
        if ($cleanHp) {
            $allApps = (clone $query)->whereNotNull('no_hp')->get();
            foreach ($allApps as $app) {
                $appCleanHp = $this->normalizePhoneNumber($app->no_hp);
                if ($appCleanHp === $cleanHp) {
                    $matchedIds[] = $app->id;
                    $matches[] = "No HP ({$noHp}) sama dengan pengajuan {$app->nomor_pengajuan} - Program {$app->program->nama} ({$app->nama_pemohon})";
                }
            }
        }

        // 4. Cek Kemiripan Alamat
        if (! empty($alamat) && strlen($alamat) >= 8) {
            $normalizedTarget = $this->normalizeAddress($alamat);
            $threshold = config('monitoring.address_similarity_threshold', 75);

            $candidateApps = (clone $query)->whereNotNull('alamat')->get();
            foreach ($candidateApps as $app) {
                $normalizedCandidate = $this->normalizeAddress($app->alamat);
                if (empty($normalizedCandidate)) {
                    continue;
                }

                // Substring containment or similarity
                if (str_contains($normalizedCandidate, $normalizedTarget) || str_contains($normalizedTarget, $normalizedCandidate)) {
                    $matchedIds[] = $app->id;
                    $matches[] = "Alamat identik/serupa dengan pengajuan {$app->nomor_pengajuan} - Program {$app->program->nama} ({$app->nama_pemohon})";
                    continue;
                }

                similar_text($normalizedTarget, $normalizedCandidate, $percent);
                if ($percent >= $threshold) {
                    $roundedPercent = round($percent);
                    $matchedIds[] = $app->id;
                    $matches[] = "Alamat memiliki kemiripan {$roundedPercent}% dengan pengajuan {$app->nomor_pengajuan} - Program {$app->program->nama} ({$app->nama_pemohon})";
                }
            }
        }

        $hasDup = ! empty($matches);
        $notes = $hasDup ? implode('; ', $matches) : null;
        $uniqueIds = array_values(array_unique($matchedIds));

        return [
            'has_duplicate' => $hasDup,
            'is_duplicate' => $hasDup,
            'notes' => $notes,
            'keterangan' => $notes,
            'matched_ids' => $uniqueIds,
            'matches' => $uniqueIds,
        ];
    }

    /**
     * Alias for detect() method.
     */
    public function check(array $data, ?int $ignoreApplicationId = null): array
    {
        return $this->detect($data, $ignoreApplicationId);
    }

    /**
     * Normalize Indonesian phone numbers (+62812 -> 0812, 62812 -> 0812).
     */
    protected function normalizePhoneNumber(string $phone): string
    {
        $clean = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($clean, '62')) {
            $clean = '0' . substr($clean, 2);
        } elseif (str_starts_with($clean, '8')) {
            $clean = '0' . $clean;
        }

        return $clean;
    }

    /**
     * Normalize address text by stripping common prefixes, punctuation, and extra whitespace.
     */
    protected function normalizeAddress(string $address): string
    {
        $str = mb_strtolower(trim($address), 'UTF-8');
        // Replace punctuation with space
        $str = preg_replace('/[.,\-\/\\\]+/', ' ', $str);
        // Replace common abbreviations
        $str = preg_replace('/\b(jalan|jl|jln)\b/i', '', $str);
        $str = preg_replace('/\b(nomor|no)\b/i', '', $str);
        $str = preg_replace('/\b(rt|rw|kel|desa|kec|kota|kab|blok|gang|gg)\b/i', '', $str);
        // Remove multiple spaces
        $str = preg_replace('/\s+/', ' ', $str);

        return trim($str);
    }
}
