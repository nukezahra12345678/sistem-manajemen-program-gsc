<?php

namespace Database\Seeders;

use App\Models\CareFormTemplate;
use Illuminate\Database\Seeder;

class CareFormTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Template Tipe A (Asrama / Pondok Pesantren)
        $templateA = CareFormTemplate::updateOrCreate(
            ['tipe' => 'A', 'versi' => '1.0'],
            [
                'nama' => 'Laporan Bulanan Santri Asrama (Tipe A)',
                'deskripsi' => 'Template laporan pemantauan santri asrama/pondok pesantren: pendidikan, tahfiz Al-Quran, karakter, dan adab asrama.',
                'is_active' => true,
            ]
        );

        // Sections Template A
        $secA1 = $templateA->sections()->updateOrCreate(['kode' => 'pendidikan'], [
            'judul' => 'Pendidikan & Prestasi Akademik',
            'deskripsi' => 'Kehadiran sekolah, nilai rata-rata, dan prestasi santri di kelas.',
            'urutan' => 1,
            'tampil_ke_donatur' => true,
        ]);
        $secA1->fields()->delete();
        $secA1->fields()->createMany([
            ['kode' => 'kehadiran_sekolah', 'label' => 'Tingkat Kehadiran Masuk Kelas (%)', 'tipe_input' => 'number', 'wajib' => true, 'petunjuk' => 'Persentase kehadiran (contoh: 95)', 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'nilai_rata_rata', 'label' => 'Rata-rata Nilai / Peringkat Kelas', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Contoh: 88.5 (Peringkat 2 dari 30 santri)', 'urutan' => 2, 'tampil_ke_donatur' => true],
            ['kode' => 'pelajaran_favorit', 'label' => 'Mata Pelajaran yang Paling Diminati', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Contoh: Bahasa Arab, Matematika, Fiqih', 'urutan' => 3, 'tampil_ke_donatur' => true],
            ['kode' => 'prestasi_akademik', 'label' => 'Capaian Prestasi / Apresiasi Bulan Ini', 'tipe_input' => 'textarea', 'wajib' => false, 'petunjuk' => 'Juara lomba, nilai ujian tertinggi, atau sertifikat', 'urutan' => 4, 'tampil_ke_donatur' => true],
        ]);

        $secA2 = $templateA->sections()->updateOrCreate(['kode' => 'tahfiz_ibadah'], [
            'judul' => 'Perkembangan Tahfiz Al-Qur\'an & Ibadah',
            'deskripsi' => 'Progres hafalan Quran, setoran juz/surah, murajaah, dan shalat berjamaah.',
            'urutan' => 2,
            'tampil_ke_donatur' => true,
        ]);
        $secA2->fields()->delete();
        $secA2->fields()->createMany([
            ['kode' => 'total_hafalan', 'label' => 'Total Akumulasi Hafalan Al-Qur\'an', 'tipe_input' => 'text', 'wajib' => true, 'petunjuk' => 'Contoh: 4 Juz (Juz 30, 29, 28, 1)', 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'ziyadah_bulan_ini', 'label' => 'Setoran Hafalan Baru (Ziyadah) Bulan Ini', 'tipe_input' => 'text', 'wajib' => true, 'petunjuk' => 'Contoh: QS. Al-Mulk ayat 1-30 (1 Juz)', 'urutan' => 2, 'tampil_ke_donatur' => true],
            ['kode' => 'kualitas_murajaah', 'label' => 'Kelancaran Muraja\'ah Hafalan', 'tipe_input' => 'select', 'opsi' => ['Mumtaz (Sangat Lancar & Fasih)', 'Jayyid Jiddan (Lancar)', 'Jayyid (Cukup Lancar)', 'Perlu Ditingkatkan'], 'wajib' => true, 'urutan' => 3, 'tampil_ke_donatur' => true],
            ['kode' => 'shalat_berjamaah', 'label' => 'Kedisiplinan Shalat 5 Waktu di Masjid', 'tipe_input' => 'select', 'opsi' => ['Selalu Berjamaah di Shaf Pertama/Awal', 'Hampir Selalu Tepat Waktu', 'Kadang Masbuk', 'Perlu Pendampingan Ustadz'], 'wajib' => true, 'urutan' => 4, 'tampil_ke_donatur' => true],
        ]);

        $secA3 = $templateA->sections()->updateOrCreate(['kode' => 'karakter_asrama'], [
            'judul' => 'Karakter, Adab & Kehidupan Asrama',
            'deskripsi' => 'Kemandirian, adab santri, kebersihan kamar, dan pergaulan di pondok.',
            'urutan' => 3,
            'tampil_ke_donatur' => true,
        ]);
        $secA3->fields()->delete();
        $secA3->fields()->createMany([
            ['kode' => 'kemandirian_kebersihan', 'label' => 'Kemandirian & Kebersihan Diri / Kamar', 'tipe_input' => 'select', 'opsi' => ['Sangat Mandiri & Menjaga Kebersihan', 'Baik & Tertib Membantu Piket', 'Cukup Rapi', 'Perlu Sering Diingatkan'], 'wajib' => true, 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'adab_pergaulan', 'label' => 'Adab kepada Ustadz & Kawan Santri', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Sopan santun, saling membantu, ramah dan rukun', 'urutan' => 2, 'tampil_ke_donatur' => true],
            ['kode' => 'ekskul_keterampilan', 'label' => 'Aktivitas Ekstrakurikuler / Bakat Minat', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Contoh: Pidato Bahasa Arab, Hadrah, Silat, Pramuka', 'urutan' => 3, 'tampil_ke_donatur' => true],
        ]);

        $secA4 = $templateA->sections()->updateOrCreate(['kode' => 'kesehatan_suasana'], [
            'judul' => 'Kondisi Kesehatan & Suasana Hati',
            'deskripsi' => 'Kondisi fisik santri dan semangat belajar di asrama.',
            'urutan' => 4,
            'tampil_ke_donatur' => true,
        ]);
        $secA4->fields()->delete();
        $secA4->fields()->createMany([
            ['kode' => 'kondisi_kesehatan', 'label' => 'Status Kesehatan Fisik Bulan Ini', 'tipe_input' => 'select', 'opsi' => ['Sehat Bugar & Prima', 'Sempat Sakit Ringan (Flu/Batuk) dan Pulih', 'Pernah Dirawat di UKS/Klinik', 'Dalam Pengawasan Medis'], 'wajib' => true, 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'suasana_hati', 'label' => 'Suasana Hati & Semangat Santri', 'tipe_input' => 'select', 'opsi' => ['Sangat Bahagia & Antusias Belajar', 'Senang & Penuh Semangat', 'Tenang & Khidmat', 'Sedang Rindu Orang Tua', 'Kurang Bersemangat'], 'wajib' => true, 'urutan' => 2, 'tampil_ke_donatur' => true],
        ]);

        $secA5 = $templateA->sections()->updateOrCreate(['kode' => 'kebutuhan_doa'], [
            'judul' => 'Kebutuhan Santri & Pesan untuk Donatur',
            'deskripsi' => 'Kebutuhan alat pendukung belajar dan doa tulus santri kepada orang tua asuh.',
            'urutan' => 5,
            'tampil_ke_donatur' => true,
        ]);
        $secA5->fields()->delete();
        $secA5->fields()->createMany([
            ['kode' => 'kebutuhan_belajar', 'label' => 'Kebutuhan Kitab / Perlengkapan Santri', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Contoh: Kitab Fathul Qorib, mushaf tahfiz, sepatu sekolah', 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'doa_untuk_donatur', 'label' => 'Pesan & Doa Tulus untuk Bapak/Ibu Donatur', 'tipe_input' => 'textarea', 'wajib' => true, 'petunjuk' => 'Tuliskan ucapan terima kasih dan doa keberkahan untuk donatur...', 'urutan' => 2, 'tampil_ke_donatur' => true],
        ]);

        // 2. Template Tipe B (Keluarga / Non-Asrama)
        $templateB = CareFormTemplate::updateOrCreate(
            ['tipe' => 'B', 'versi' => '1.0'],
            [
                'nama' => 'Laporan Bulanan Anak Asuh Keluarga (Tipe B)',
                'deskripsi' => 'Template laporan pemantauan anak asuh non-asrama (tinggal bersama keluarga): sekolah formal, ibadah rumah, kesehatan, dan kondisi keluarga.',
                'is_active' => true,
            ]
        );

        $secB1 = $templateB->sections()->updateOrCreate(['kode' => 'sekolah'], [
            'judul' => 'Pendidikan & Kehadiran di Sekolah',
            'deskripsi' => 'Perkembangan belajar anak di sekolah umum/madrasah.',
            'urutan' => 1,
            'tampil_ke_donatur' => true,
        ]);
        $secB1->fields()->delete();
        $secB1->fields()->createMany([
            ['kode' => 'kehadiran_sekolah', 'label' => 'Tingkat Kehadiran di Sekolah (%)', 'tipe_input' => 'number', 'wajib' => true, 'petunjuk' => 'Persentase masuk sekolah (contoh: 98)', 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'nilai_tugas_ulangan', 'label' => 'Capaian Nilai Tugas & Ulangan Harian', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Contoh: Nilai rata-rata 86, tuntas semua mapel', 'urutan' => 2, 'tampil_ke_donatur' => true],
            ['kode' => 'pelajaran_favorit', 'label' => 'Mata Pelajaran yang Paling Disukai', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Contoh: IPA, Bahasa Indonesia, Seni Budaya', 'urutan' => 3, 'tampil_ke_donatur' => true],
            ['kode' => 'aktivitas_positif_sekolah', 'label' => 'Aktivitas Positif / Organisasi Sekolah', 'tipe_input' => 'textarea', 'wajib' => false, 'petunjuk' => 'Ikut PMR, Pramuka, kelompok belajar, dll.', 'urutan' => 4, 'tampil_ke_donatur' => true],
        ]);

        $secB2 = $templateB->sections()->updateOrCreate(['kode' => 'ibadah_rumah'], [
            'judul' => 'Ibadah Harian & Mengaji di Lingkungan',
            'deskripsi' => 'Kedisiplinan shalat dan mengaji TPA/Al-Qur\'an di rumah.',
            'urutan' => 2,
            'tampil_ke_donatur' => true,
        ]);
        $secB2->fields()->delete();
        $secB2->fields()->createMany([
            ['kode' => 'shalat_lima_waktu', 'label' => 'Pelaksanaan Shalat Fardhu 5 Waktu', 'tipe_input' => 'select', 'opsi' => ['Tertib 5 Waktu Mandiri', 'Sering Tepat Waktu', 'Kadang Perlu Diingatkan Orang Tua', 'Perlu Bimbingan Ekstra'], 'wajib' => true, 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'capaian_mengaji', 'label' => 'Capaian Belajar Al-Qur\'an / TPQ', 'tipe_input' => 'text', 'wajib' => true, 'petunjuk' => 'Contoh: Juz 30 (QS. Al-A\'la) / Iqro Jilid 5 / Rutin Tadarus', 'urutan' => 2, 'tampil_ke_donatur' => true],
            ['kode' => 'bantu_orang_tua', 'label' => 'Membantu Orang Tua & Budi Pekerti di Rumah', 'tipe_input' => 'select', 'opsi' => ['Sangat Rajin Membantu Pekerjaan Rumah', 'Penurut & Sopan kepada Orang Tua', 'Cukup Baik', 'Kadang Masih Bermain HP'], 'wajib' => true, 'urutan' => 3, 'tampil_ke_donatur' => true],
        ]);

        // Section 3: KONDISI KELUARGA (INTERNAL ONLY - TAMPIL_KE_DONATUR = FALSE)
        $secB3 = $templateB->sections()->updateOrCreate(['kode' => 'kondisi_keluarga'], [
            'judul' => 'Kondisi Sosial & Ekonomi Keluarga (Internal GSC)',
            'deskripsi' => 'Bagian ini bersifat rahasia untuk tim pembina GSC dan TIDAK AKAN dicetak ke PDF donatur.',
            'urutan' => 3,
            'tampil_ke_donatur' => false,
        ]);
        $secB3->fields()->delete();
        $secB3->fields()->createMany([
            ['kode' => 'pekerjaan_wali_terkini', 'label' => 'Pekerjaan / Sumber Nafkah Orang Tua Terkini', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Contoh: Buruh harian lepas / pedagang kecil', 'urutan' => 1, 'tampil_ke_donatur' => false],
            ['kode' => 'kendala_keluarga', 'label' => 'Kendala Finansial / Tempat Tinggal Bulan Ini', 'tipe_input' => 'textarea', 'wajib' => false, 'petunjuk' => 'Informasi tunggakan kontrakan, biaya pengobatan keluarga, dll.', 'urutan' => 2, 'tampil_ke_donatur' => false],
            ['kode' => 'catatan_intervensi_gsc', 'label' => 'Rekomendasi Bantuan Tambahan dari Pendamping', 'tipe_input' => 'textarea', 'wajib' => false, 'petunjuk' => 'Apakah butuh intervensi paket sembako, benah rumah, dll.', 'urutan' => 3, 'tampil_ke_donatur' => false],
        ]);

        $secB4 = $templateB->sections()->updateOrCreate(['kode' => 'kesehatan_anak'], [
            'judul' => 'Kondisi Kesehatan & Tumbuh Kembang',
            'deskripsi' => 'Kesehatan fisik anak dan asupan gizi di rumah.',
            'urutan' => 4,
            'tampil_ke_donatur' => true,
        ]);
        $secB4->fields()->delete();
        $secB4->fields()->createMany([
            ['kode' => 'kesehatan_anak', 'label' => 'Kondisi Kesehatan Anak Bulan Ini', 'tipe_input' => 'select', 'opsi' => ['Sehat, Ceria & Aktif', 'Pernah Sakit Ringan (Sudah Sembuh)', 'Sempat Izin Tidak Masuk Sekolah Karena Sakit', 'Dalam Perawatan Dokter'], 'wajib' => true, 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'pola_makan', 'label' => 'Pola Makan & Asupan Nutrisi', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Nafsu makan baik, rutin makan 3 kali sehari', 'urutan' => 2, 'tampil_ke_donatur' => true],
        ]);

        $secB5 = $templateB->sections()->updateOrCreate(['kode' => 'kebutuhan_donatur'], [
            'judul' => 'Kebutuhan Sekolah & Ucapan Terima Kasih',
            'deskripsi' => 'Kebutuhan perlengkapan belajar dan pesan anak kepada orang tua asuh.',
            'urutan' => 5,
            'tampil_ke_donatur' => true,
        ]);
        $secB5->fields()->delete();
        $secB5->fields()->createMany([
            ['kode' => 'kebutuhan_sekolah', 'label' => 'Kebutuhan Perlengkapan Sekolah yang Diperlukan', 'tipe_input' => 'text', 'wajib' => false, 'petunjuk' => 'Contoh: Buku paket semester genap, seragam pramuka, sepatu', 'urutan' => 1, 'tampil_ke_donatur' => true],
            ['kode' => 'pesan_untuk_donatur', 'label' => 'Pesan & Doa Tulus untuk Bapak/Ibu Donatur', 'tipe_input' => 'textarea', 'wajib' => true, 'petunjuk' => 'Tuliskan rasa terima kasih anak kepada donatur yang telah menyokong pendidikannya...', 'urutan' => 2, 'tampil_ke_donatur' => true],
        ]);
    }
}

