<?php

namespace App\Services;

use App\Models\AnakAsuh;
use App\Models\Donatur;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class CarePdfReportService
{
    /**
     * Siapkan payload data laporan (nyata atau prototipe sampel).
     */
    public function getReportPayload(string $tipe = 'A', ?AnakAsuh $anakAsuh = null, ?Donatur $donatur = null, ?array $customJawaban = null): array
    {
        $tipe = strtoupper($tipe) === 'B' ? 'B' : 'A';
        $now = Carbon::now();

        if (!$anakAsuh) {
            $anakAsuh = new AnakAsuh([
                'kode' => $tipe === 'A' ? 'AA-2026-0001' : 'AA-2026-0002',
                'nama' => $tipe === 'A' ? 'Muhammad Yusuf Al-Fatih' : 'Aisyah Putri Rahmadani',
                'jenis_kelamin' => $tipe === 'A' ? 'L' : 'P',
                'tipe' => $tipe,
                'tgl_lahir' => $tipe === 'A' ? '2012-05-15' : '2014-08-20',
                'sekolah' => $tipe === 'A' ? 'Pesantren Tahfiz Al-Ihsan Cilacap' : 'SD Negeri 1 Sidakaya Cilacap',
                'kelas' => $tipe === 'A' ? 'Kelas VII SMP (Jilid 4 Tahfiz)' : 'Kelas IV SD',
                'wali_nama' => $tipe === 'A' ? 'Ust. Hamdan Fauzi' : 'Ibu Mariyam',
                'wali_hp' => '081234567890',
                'wali_hubungan' => $tipe === 'A' ? 'Wali Asrama Putra' : 'Ibu Kandung',
                'alamat' => 'Komplek Asrama LAZ GSC Cilacap',
                'tgl_masuk' => '2026-01-05',
                'consent_foto' => true,
                'status' => 'aktif',
            ]);
        }

        if (!$donatur) {
            $donatur = new Donatur([
                'kode' => 'DNT-0001',
                'nama' => 'Hendra Wijaya, S.E.',
                'sapaan' => 'Bapak',
                'no_wa' => '6281298765432',
                'email' => 'hendra.wijaya@example.com',
                'status' => 'aktif',
            ]);
        }

        $highlights = $tipe === 'A' ? [
            'tahfiz' => 'Ziyadah 1 Juz',
            'tahfiz_sub' => 'Lancar menyelesaikan hafalan QS. Al-Mulk s/d Al-Qalam',
            'akademik' => 'Kehadiran 98%',
            'akademik_sub' => 'Nilai rata-rata 88.5 dan aktif di kelas formal diniyah',
            'karakter' => 'Mandiri & Disiplin',
            'karakter_sub' => 'Tertib piket kebersihan kamar asrama dan tepat waktu shalat',
        ] : [
            'sekolah' => 'Kehadiran 100%',
            'sekolah_sub' => 'Tuntas seluruh tugas belajar dan ulangan tematik',
            'ibadah' => 'Rutin TPQ Sore',
            'ibadah_sub' => 'Hafal Juz 30 s/d An-Naziat dan shalat 5 waktu tertib',
            'budi_pekerti' => 'Berbakti & Rajin',
            'budi_pekerti_sub' => 'Membantu ibu di rumah dan menjaga adik dengan penuh kasih',
        ];

        $defaultJawabanA = [
            'total_hafalan' => '4 Juz (Juz 30, 29, 28, dan 1)',
            'ziyadah_bulan_ini' => 'QS. Al-Mulk ayat 1 s/d 30 (Lancar)',
            'kualitas_murajaah' => 'Mumtaz (Sangat Lancar & Fasih)',
            'shalat_berjamaah' => 'Selalu Berjamaah di Shaf Pertama Masjid',
            'kehadiran_sekolah' => '98',
            'nilai_rata_rata' => '88.5 (Peringkat 2 di kelas)',
            'pelajaran_favorit' => 'Bahasa Arab dan Fiqih Ibadah',
            'prestasi_akademik' => 'Nilai ujian Fiqih & Bahasa Arab tertinggi di angkatan santri',
            'kemandirian_kebersihan' => 'Sangat Mandiri & Menjaga Kebersihan Kamar',
            'adab_pergaulan' => 'Santun kepada asatidz dan suka menolong sesama santri',
            'ekskul_keterampilan' => 'Latihan Pidato Bahasa Arab & Seni Hadrah',
            'kondisi_kesehatan' => 'Sehat Bugar & Prima',
            'suasana_hati' => 'Sangat Bahagia & Antusias Belajar',
            'doa_untuk_donatur' => 'Jazakumullah khairan katsiran kepada Bapak/Ibu Donatur. Semoga Allah melipatgandakan rezeki yang berkah dan memberikan kesehatan sekeluarga. Ananda mohon doa agar istiqomah menyelesaikan hafalan 30 Juz.',
        ];

        $defaultJawabanB = [
            'kehadiran_sekolah' => '100',
            'nilai_tugas_ulangan' => 'Nilai rata-rata 86, tuntas seluruh tugas sekolah',
            'pelajaran_favorit' => 'Matematika dan IPA Tematik',
            'aktivitas_positif_sekolah' => 'Aktif mengikuti kegiatan ekstrakurikuler kepramukaan',
            'shalat_lima_waktu' => 'Tertib 5 Waktu Mandiri',
            'capaian_mengaji' => 'Juz 30 (Hafal QS. An-Naba s/d Al-Infitar)',
            'bantu_orang_tua' => 'Sangat Rajin Membantu Ibu Merawat Rumah',
            'kesehatan_anak' => 'Sehat, Ceria & Aktif',
            'pola_makan' => 'Nafsu makan sangat baik, teratur makan 3 kali sehari',
            'kebutuhan_sekolah' => 'Buku modul semester genap dan tas sekolah',
            'pesan_untuk_donatur' => 'Terima kasih banyak Bapak/Ibu Donatur atas bantuan biaya sekolah untuk ananda. Semoga Allah senantiasa melimpahkan berkah dan kebahagiaan untuk Bapak/Ibu sekeluarga. Ananda akan rajin belajar.',
        ];

        $jawaban = array_merge(
            $tipe === 'A' ? $defaultJawabanA : $defaultJawabanB,
            $customJawaban ?? []
        );

        return [
            'tipe' => $tipe,
            'anakAsuh' => $anakAsuh,
            'donatur' => $donatur,
            'periodeLabel' => $now->translatedFormat('F Y'),
            'refCode' => 'GSC-' . $tipe . '-' . ($anakAsuh->kode ?? 'AA-001'),
            'highlights' => $highlights,
            'jawaban' => $jawaban,
            'laporanPengisi' => $tipe === 'A' ? 'Santri mandiri didampingi Ustadz Pembina Asrama' : 'Orang Tua / Wali didampingi Staf Pendamping GSC',
            'penandatangan' => 'Ust. Dwi Hartanto, S.Pd.I',
        ];
    }

    /**
     * Siapkan payload dan generate PDF dari instance Laporan nyata.
     */
    public function generateForLaporan(\App\Models\Laporan $laporan, ?Donatur $donatur = null): \Barryvdh\DomPDF\PDF
    {
        $laporan->loadMissing(['anakAsuh', 'period', 'fotos', 'reviewer']);
        $anak = $laporan->anakAsuh;
        $tipe = $anak->tipe === 'B' ? 'B' : 'A';

        // Tentukan donatur jika tidak diberikan secara eksplisit
        if (!$donatur) {
            $donatur = $anak->activeDonaturs()->first();
        }

        // Ambil jawaban dari sections yang tampil ke donatur
        $jawaban = $laporan->jawaban_array;

        // Ambil foto yang disetujui tampil ke donatur
        $fotos = $laporan->fotos()->where('tampil_ke_donatur', true)->orderBy('urutan')->get();

        $basePayload = $this->getReportPayload($tipe, $anak, $donatur, $jawaban);
        $basePayload['laporan'] = $laporan;
        $basePayload['fotos'] = $fotos;
        $basePayload['periodeLabel'] = $laporan->period->nama ?? now()->translatedFormat('F Y');
        $basePayload['refCode'] = 'GSC-' . $tipe . '-' . ($anak->kode ?? 'AA-001');

        if ($laporan->pengisi_label) {
            $basePayload['laporanPengisi'] = $laporan->pengisi_label . ($laporan->nama_pengisi ? ' (' . $laporan->nama_pengisi . ')' : '');
        }

        if ($laporan->reviewer) {
            $basePayload['penandatangan'] = $laporan->reviewer->name;
        }

        return $this->makePdf($tipe, $basePayload);
    }

    /**
     * Render PDF instance menggunakan DomPDF.
     */
    public function makePdf(string $tipe = 'A', array $payload = []): \Barryvdh\DomPDF\PDF
    {
        $viewName = $tipe === 'B' ? 'pdf.care_reports.tipe_b' : 'pdf.care_reports.tipe_a';

        return Pdf::loadView($viewName, $payload)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Helvetica',
            ]);
    }
}

