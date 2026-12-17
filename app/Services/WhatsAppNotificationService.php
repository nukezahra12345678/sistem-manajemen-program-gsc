<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WhatsAppNotificationService
{
    /**
     * Kirim pesan WA ucapan terima kasih saat pemohon mengirimkan pengajuan bantuan baru.
     */
    public function sendApplicationReceived(Application $application): bool
    {
        if (blank($application->no_hp)) {
            return false;
        }

        $application->loadMissing('program');

        $programName = $application->program?->nama ?? 'Program Bantuan LAZ GSC';
        $trackingUrl = route('public.tracking.index');

        $message = implode("\n", [
            "Assalamu'alaikum Wr. Wb.",
            '',
            "Yth. Bapak/Ibu *{$application->nama_pemohon}*,",
            '',
            'Terima kasih telah mengajukan permohonan bantuan melalui *LAZ Gerak Sedekah Cilacap (GSC)*. Permohonan Anda telah kami terima dengan rincian berikut:',
            '',
            "• *Program:* {$programName}",
            "• *No. Pengajuan:* {$application->nomor_pengajuan}",
            '• *Status:* Menunggu Pemeriksaan Berkas',
            '',
            'Saat ini berkas Anda sudah masuk dalam antrean pemeriksaan Tim Program kami. Anda dapat memantau perkembangan status pengajuan kapan saja melalui tautan berikut:',
            $trackingUrl,
            '',
            'Semoga Allah SWT senantiasa memudahkan segala urusan kita bersama.',
            '',
            "Wassalamu'alaikum Wr. Wb.",
            '*Admin Layanan LAZ GSC Cilacap*',
        ]);

        return $this->sendMessage($application->no_hp, $message, [
            'event' => 'pengajuan_baru',
            'application_id' => $application->id,
            'nomor_pengajuan' => $application->nomor_pengajuan,
        ]);
    }

    /**
     * Kirim pesan WA pemberitahuan singkat saat admin menandai adanya perbaikan berkas.
     */
    public function sendRepairRequested(Application $application, string $catatanPublik, ?string $namaDokumen = null): bool
    {
        if (blank($application->no_hp)) {
            return false;
        }

        $application->loadMissing('program');

        $programName = $application->program?->nama ?? 'Program Bantuan LAZ GSC';
        $trackingUrl = route('public.tracking.index');

        $lines = [
            "Assalamu'alaikum Wr. Wb.",
            '',
            "Yth. Bapak/Ibu *{$application->nama_pemohon}*,",
            '',
            "Berdasarkan hasil pemeriksaan berkas pada permohonan bantuan *{$programName}* (No. *{$application->nomor_pengajuan}*), terdapat berkas yang *perlu diperbaiki* agar proses dapat segera dilanjutkan:",
            '',
        ];

        if (filled($namaDokumen)) {
            $lines[] = "• *Berkas:* {$namaDokumen}";
        }

        $lines[] = "• *Catatan Admin:* {$catatanPublik}";
        $lines[] = '';
        $lines[] = 'Silakan unggah ulang berkas perbaikan melalui menu *Cek Status* pada tautan berikut:';
        $lines[] = $trackingUrl;
        $lines[] = '';
        $lines[] = 'Terima kasih atas kerja samanya. Jika ada kendala, silakan balas pesan ini.';
        $lines[] = '*Admin Layanan LAZ GSC Cilacap*';

        return $this->sendMessage($application->no_hp, implode("\n", $lines), [
            'event' => 'perlu_perbaikan',
            'application_id' => $application->id,
            'nomor_pengajuan' => $application->nomor_pengajuan,
            'dokumen' => $namaDokumen,
        ]);
    }

    /**
     * Kirim pesan WA pemberitahuan saat permohonan bantuan telah disetujui & selesai diproses.
     */
    public function sendApplicationCompleted(Application $application, ?string $catatan = null): bool
    {
        if (blank($application->no_hp)) {
            return false;
        }

        $application->loadMissing('program');

        $programName = $application->program?->nama ?? 'Program Bantuan LAZ GSC';
        $trackingUrl = route('public.tracking.index');

        $lines = [
            "Assalamu'alaikum Wr. Wb.",
            '',
            "Yth. Bapak/Ibu *{$application->nama_pemohon}*,",
            '',
            "Alhamdulillah, permohonan bantuan Anda untuk program *{$programName}* telah *SELESAI DIPROSES* dengan rincian:",
            '',
            "• *No. Pengajuan:* {$application->nomor_pengajuan}",
            "• *Program:* {$programName}",
            '• *Status:* Selesai (Disetujui)',
        ];

        if (filled($catatan)) {
            $lines[] = "• *Catatan:* {$catatan}";
        }

        $lines[] = '';
        $lines[] = 'Anda dapat melihat ringkasan status permohonan melalui tautan berikut:';
        $lines[] = $trackingUrl;
        $lines[] = '';
        $lines[] = 'Terima kasih telah mempercayakan layanan bantuan melalui *LAZ Gerak Sedekah Cilacap (GSC)*. Semoga bermanfaat dan membawa keberkahan bagi keluarga.';
        $lines[] = '';
        $lines[] = "Wassalamu'alaikum Wr. Wb.";
        $lines[] = '*Admin Layanan LAZ GSC Cilacap*';

        return $this->sendMessage($application->no_hp, implode("\n", $lines), [
            'event' => 'pengajuan_selesai',
            'application_id' => $application->id,
            'nomor_pengajuan' => $application->nomor_pengajuan,
        ]);
    }

    /**
     * Kirim pesan WhatsApp melalui gateway yang dikonfigurasi (Fonnte atau mode simulasi log).
     */
    public function sendMessage(string $phone, string $message, array $context = []): bool
    {
        if (! config('services.whatsapp.enabled', false)) {
            return false;
        }

        $target = $this->formatPhoneForGateway($phone);
        if ($target === '') {
            Log::warning('[WhatsApp] Nomor tujuan tidak valid, pesan dilewati.', array_merge($context, [
                'raw_phone' => $phone,
            ]));

            return false;
        }

        $driver = strtolower((string) config('services.whatsapp.driver', 'log'));
        $token = (string) config('services.whatsapp.token', '');

        // Mode simulasi / fallback aman jika token gateway belum diisi
        if ($driver !== 'fonnte' || blank($token)) {
            Log::info('[WhatsApp Simulation] Pesan WA tercatat di log (belum dikirim ke gateway).', array_merge($context, [
                'driver' => $driver,
                'target' => $target,
                'message' => $message,
            ]));

            return true;
        }

        $endpoint = (string) config('services.whatsapp.endpoint', 'https://api.fonnte.com/send');
        $countryCode = (string) config('services.whatsapp.country_code', '62');
        $timeout = (int) config('services.whatsapp.timeout', 10);

        try {
            $response = Http::timeout($timeout)
                ->withHeaders([
                    'Authorization' => $token,
                ])
                ->asForm()
                ->post($endpoint, [
                    'target' => $target,
                    'message' => $message,
                    'countryCode' => $countryCode,
                ]);

            $payload = $response->json();
            $gatewayOk = $response->successful() && (! is_array($payload) || ($payload['status'] ?? true) !== false);

            if ($gatewayOk) {
                Log::info('[WhatsApp] Pesan berhasil dikirim via gateway.', array_merge($context, [
                    'target' => $target,
                    'status' => $response->status(),
                    'response' => $payload,
                ]));

                return true;
            }

            Log::warning('[WhatsApp] Gateway mengembalikan status gagal.', array_merge($context, [
                'target' => $target,
                'status' => $response->status(),
                'body' => $response->body(),
            ]));

            return false;
        } catch (Throwable $e) {
            Log::error('[WhatsApp] Gagal menghubungi WA Gateway.', array_merge($context, [
                'target' => $target,
                'error' => $e->getMessage(),
            ]));

            return false;
        }
    }

    /**
     * Normalisasi nomor HP Indonesia ke format internasional tanpa '+' (contoh: 0812xxx -> 62812xxx).
     */
    public function formatPhoneForGateway(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }

        $countryCode = preg_replace('/[^0-9]/', '', (string) config('services.whatsapp.country_code', '62')) ?: '62';

        if (str_starts_with($digits, '0')) {
            return $countryCode . substr($digits, 1);
        }

        if (str_starts_with($digits, $countryCode)) {
            return $digits;
        }

        return $countryCode . $digits;
    }
}

