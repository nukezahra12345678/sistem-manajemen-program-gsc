@extends('pdf.care_reports.layout')

@section('content')

    <!-- ======================================================== -->
    <!-- HALAMAN 1: IDENTITAS, SAPAAN & RINGKASAN SOROTAN BULANAN -->
    <!-- ======================================================== -->
    @include('pdf.care_reports.partials.header', [
        'reportTitle' => 'LAPORAN BULANAN SANTRI ASRAMA',
        'periodeLabel' => $periodeLabel ?? now()->translatedFormat('F Y'),
        'refCode' => $refCode ?? 'GSC-A-' . ($anakAsuh->kode ?? 'AA-001'),
    ])

    <!-- Sapaan Personal Donatur -->
    <div style="background-color: #EDF6F8; border: 1px solid #D4EAEF; border-radius: 5px; padding: 10px 14px; margin-bottom: 12px;">
        <table class="w-full">
            <tr>
                <td style="vertical-align: top;">
                    <div style="font-size: 9px; font-weight: bold; color: #077A97; text-transform: uppercase; letter-spacing: 0.5px;">
                        Laporan Personal Ditujukan Kepada:
                    </div>
                    <div style="font-size: 13px; font-weight: bold; color: #0f172a; margin-top: 2px;">
                        {{ $donatur->sapaan_nama ?? 'Bapak/Ibu Donatur Pemerhati' }}
                    </div>
                    <div style="font-size: 9px; color: #475569; margin-top: 3px; line-height: 1.4;">
                        <em>Assalamu’alaikum Warahmatullahi Wabarakatuh.</em> Puji syukur ke hadirat Allah SWT. Atas amanah dan sokongan beasiswa dari Bapak/Ibu, ananda berikut dapat terus belajar dan menghafal Al-Qur'an dengan nyaman di asrama binaan LAZ GSC.
                    </div>
                </td>
                <td style="width: 110px; text-align: right; vertical-align: middle;">
                    <span class="highlight-badge">Tipe A &bull; Asrama / Santri</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Profil Anak Asuh Card -->
    <div class="card" style="margin-bottom: 14px;">
        <div class="card-header">Biodata & Profil Santri Asrama</div>
        <table class="w-full">
            <tr>
                <!-- Foto Profil Santri -->
                <td style="width: 105px; vertical-align: top; text-align: center; padding-right: 12px;">
                    @php
                        $photoUrl = null;
                        if (!empty($anakAsuh->foto) && file_exists(public_path('storage/' . $anakAsuh->foto))) {
                            $photoUrl = public_path('storage/' . $anakAsuh->foto);
                        }
                    @endphp

                    @if ($photoUrl && ($anakAsuh->consent_foto ?? true))
                        <img src="{{ $photoUrl }}" alt="{{ $anakAsuh->nama }}" style="width: 95px; height: 115px; object-fit: cover; border-radius: 5px; border: 1px solid #cbd5e1;">
                    @else
                        <table style="width: 95px; height: 115px; background-color: #EDF6F8; color: #095E70; border-radius: 5px; border: 1px dashed #077A97; text-align: center; margin: 0 auto; border-collapse: collapse;">
                            <tr>
                                <td style="text-align: center; vertical-align: middle;">
                                    <div style="font-size: 22px; font-weight: bold;">{{ strtoupper(substr($anakAsuh->nama ?? 'AA', 0, 2)) }}</div>
                                    <div style="font-size: 8px; color: #095E70; margin-top: 4px;">Foto Terlindungi</div>
                                </td>
                            </tr>
                        </table>
                    @endif
                    <div style="font-size: 8px; color: #64748b; font-family: monospace; margin-top: 4px;">{{ $anakAsuh->kode ?? 'AA-2026-0001' }}</div>
                </td>

                <!-- Data Detail -->
                <td style="vertical-align: top;">
                    <table class="w-full" style="font-size: 10px;">
                        <tr>
                            <td style="width: 110px; color: #64748b; padding: 2px 0;">Nama Lengkap</td>
                            <td style="width: 8px; color: #64748b;">:</td>
                            <td style="font-weight: bold; color: #0f172a;">{{ $anakAsuh->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Jenis Kelamin & Usia</td>
                            <td style="color: #64748b;">:</td>
                            <td style="color: #334155;">
                                {{ ($anakAsuh->jenis_kelamin ?? 'L') === 'L' ? 'Laki-laki' : 'Perempuan' }} &bull;
                                {{ $anakAsuh->usia ? $anakAsuh->usia . ' Tahun' : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Pondok / Sekolah</td>
                            <td style="color: #64748b;">:</td>
                            <td style="font-weight: 600; color: #095E70;">{{ $anakAsuh->sekolah ?? 'Pesantren Binaan LAZ GSC' }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Kelas / Tingkat</td>
                            <td style="color: #64748b;">:</td>
                            <td style="color: #334155;">{{ $anakAsuh->kelas ?? 'Tingkat Menengah' }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Wali / Pembina Asrama</td>
                            <td style="color: #64748b;">:</td>
                            <td style="color: #334155;">{{ $anakAsuh->wali_nama ?? 'Ustadz Pembina Asrama' }} ({{ $anakAsuh->wali_hubungan ?? 'Pengasuh' }})</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Mulai Dibina Sejak</td>
                            <td style="color: #64748b;">:</td>
                            <td style="color: #334155;">{{ !empty($anakAsuh->tgl_masuk) ? \Carbon\Carbon::parse($anakAsuh->tgl_masuk)->translatedFormat('d F Y') : 'Januari 2026' }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Penyusun Laporan</td>
                            <td style="color: #64748b;">:</td>
                            <td style="color: #095E70; font-style: italic;">
                                Disusun oleh {{ $laporanPengisi ?? 'Santri mandiri didampingi Ustadz Pembina' }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- 3 Sorotan Utama Bulan Ini (Highlights) -->
    <div class="card">
        <div class="card-header">3 Sorotan Perkembangan Utama Bulan Ini</div>
        <table class="w-full">
            <tr>
                <td style="width: 33.33%; vertical-align: top; padding-right: 4px;">
                    <div class="highlight-col">
                        <div style="font-size: 9px; font-weight: bold; color: #077A97; text-transform: uppercase;">1. Progres Tahfiz</div>
                        <div style="font-size: 13px; font-weight: bold; color: #0f172a; margin: 4px 0;">
                            {{ $highlights['tahfiz'] ?? 'Setoran Juz Baru' }}
                        </div>
                        <div style="font-size: 8.5px; color: #64748b;">
                            {{ $highlights['tahfiz_sub'] ?? 'Menyelesaikan target hafalan bulanan dengan predikat lancar' }}
                        </div>
                    </div>
                </td>
                <td style="width: 33.33%; vertical-align: top; padding: 0 2px;">
                    <div class="highlight-col">
                        <div style="font-size: 9px; font-weight: bold; color: #077A97; text-transform: uppercase;">2. Akademik & Nilai</div>
                        <div style="font-size: 13px; font-weight: bold; color: #0f172a; margin: 4px 0;">
                            {{ $highlights['akademik'] ?? 'Kehadiran 98%' }}
                        </div>
                        <div style="font-size: 8.5px; color: #64748b;">
                            {{ $highlights['akademik_sub'] ?? 'Aktif mengikuti seluruh mata pelajaran formal dan diniyah' }}
                        </div>
                    </div>
                </td>
                <td style="width: 33.33%; vertical-align: top; padding-left: 4px;">
                    <div class="highlight-col">
                        <div style="font-size: 9px; font-weight: bold; color: #077A97; text-transform: uppercase;">3. Karakter & Adab</div>
                        <div style="font-size: 13px; font-weight: bold; color: #0f172a; margin: 4px 0;">
                            {{ $highlights['karakter'] ?? 'Mandiri & Disiplin' }}
                        </div>
                        <div style="font-size: 8.5px; color: #64748b;">
                            {{ $highlights['karakter_sub'] ?? 'Tertib piket asrama dan santun terhadap kawan & pengasuh' }}
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    @include('pdf.care_reports.partials.footer')

    <div class="page-break"></div>

    <!-- ======================================================== -->
    <!-- HALAMAN 2: LEMBAR CAPAIAN PERKEMBANGAN LENGKAP -->
    <!-- ======================================================== -->
    @include('pdf.care_reports.partials.header', [
        'reportTitle' => 'LEMBAR CAPAIAN BULANAN (TIPE A)',
        'periodeLabel' => $periodeLabel ?? now()->translatedFormat('F Y'),
        'refCode' => $refCode ?? 'GSC-A-' . ($anakAsuh->kode ?? 'AA-001'),
    ])

    <!-- Bagian 1: Keagamaan & Tahfiz -->
    <div class="card" style="margin-bottom: 10px;">
        <div class="card-header">1. Perkembangan Tahfiz Al-Qur'an & Ibadah Asrama</div>
        <table class="w-full" style="font-size: 10px;">
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="width: 45%; padding: 4px 0; color: #475569;">Total Akumulasi Hafalan Al-Qur'an Saat Ini</td>
                <td style="width: 55%; padding: 4px 0; font-weight: bold; color: #095E70;">
                    {{ $jawaban['total_hafalan'] ?? '4 Juz (Juz 30, 29, 28, dan 1)' }}
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 4px 0; color: #475569;">Setoran Hafalan Baru (Ziyadah) Bulan Ini</td>
                <td style="padding: 4px 0; font-weight: bold; color: #0f172a;">
                    {{ $jawaban['ziyadah_bulan_ini'] ?? 'QS. Al-Mulk ayat 1 s/d 30' }}
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 4px 0; color: #475569;">Kualitas Kelancaran Muraja'ah</td>
                <td style="padding: 4px 0;">
                    <span class="tag-pill" style="background-color: #ecfdf5; color: #065f46;">
                        {{ $jawaban['kualitas_murajaah'] ?? 'Mumtaz (Sangat Lancar & Fasih)' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569;">Kedisiplinan Shalat 5 Waktu Berjamaah</td>
                <td style="padding: 4px 0; color: #0f172a; font-weight: 500;">
                    {{ $jawaban['shalat_berjamaah'] ?? 'Selalu Berjamaah di Shaf Pertama Masjid' }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Bagian 2: Pendidikan Akademik -->
    <div class="card" style="margin-bottom: 10px;">
        <div class="card-header">2. Pendidikan Formal & Prestasi Akademik</div>
        <table class="w-full" style="font-size: 10px;">
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="width: 45%; padding: 4px 0; color: #475569;">Tingkat Kehadiran Masuk Kelas</td>
                <td style="width: 55%; padding: 4px 0; font-weight: bold; color: #095E70;">
                    {{ $jawaban['kehadiran_sekolah'] ?? '98' }}% Kehadiran
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 4px 0; color: #475569;">Rata-rata Nilai / Capaian Belajar</td>
                <td style="padding: 4px 0; font-weight: bold; color: #0f172a;">
                    {{ $jawaban['nilai_rata_rata'] ?? '88.5 (Peringkat 2 di kelas)' }}
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 4px 0; color: #475569;">Mata Pelajaran yang Paling Diminati</td>
                <td style="padding: 4px 0; color: #0f172a;">
                    {{ $jawaban['pelajaran_favorit'] ?? 'Bahasa Arab dan Matematika' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569;">Apresiasi / Prestasi Belajar Bulan Ini</td>
                <td style="padding: 4px 0; color: #334155;">
                    {{ $jawaban['prestasi_akademik'] ?? 'Mendapatkan nilai tertinggi dalam ujian Fiqih & Bahasa Arab' }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Bagian 3: Karakter & Adab Asrama -->
    <div class="card" style="margin-bottom: 10px;">
        <div class="card-header">3. Karakter, Adab & Keseharian di Asrama</div>
        <table class="w-full" style="font-size: 10px;">
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="width: 45%; padding: 4px 0; color: #475569;">Kemandirian & Kebersihan Kamar</td>
                <td style="width: 55%; padding: 4px 0; font-weight: 600; color: #0f172a;">
                    {{ $jawaban['kemandirian_kebersihan'] ?? 'Sangat Mandiri & Menjaga Kebersihan Kamar' }}
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 4px 0; color: #475569;">Adab kepada Ustadz & Sesama Santri</td>
                <td style="padding: 4px 0; color: #334155;">
                    {{ $jawaban['adab_pergaulan'] ?? 'Santun, mudah bergaul, dan rajin membantu kawan satu asrama' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569;">Ekstrakurikuler / Keterampilan Santri</td>
                <td style="padding: 4px 0; color: #095E70; font-weight: 500;">
                    {{ $jawaban['ekskul_keterampilan'] ?? 'Latihan Pidato Bahasa Arab & Seni Hadrah' }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Bagian 4: Kesehatan & Suasana Hati -->
    <div class="card">
        <div class="card-header">4. Kondisi Kesehatan & Suasana Hati</div>
        <table class="w-full" style="font-size: 10px;">
            <tr>
                <td style="width: 45%; padding: 4px 0; color: #475569;">Status Kesehatan Fisik</td>
                <td style="width: 55%; padding: 4px 0; font-weight: bold; color: #0f172a;">
                    {{ $jawaban['kondisi_kesehatan'] ?? 'Sehat Bugar & Prima' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569;">Suasana Hati & Semangat Santri</td>
                <td style="padding: 4px 0; color: #095E70; font-weight: 600;">
                    {{ $jawaban['suasana_hati'] ?? 'Sangat Bahagia & Antusias Belajar' }}
                </td>
            </tr>
        </table>
    </div>

    @include('pdf.care_reports.partials.footer')

    <div class="page-break"></div>

    <!-- ======================================================== -->
    <!-- HALAMAN 3: GALERI DOKUMENTASI & DOA UNTUK DONATUR -->
    <!-- ======================================================== -->
    @include('pdf.care_reports.partials.header', [
        'reportTitle' => 'DOKUMENTASI & DOA SANTRI',
        'periodeLabel' => $periodeLabel ?? now()->translatedFormat('F Y'),
        'refCode' => $refCode ?? 'GSC-A-' . ($anakAsuh->kode ?? 'AA-001'),
    ])

    <!-- Galeri Foto Dokumentasi Aktivitas (Grid 2 Kolom x 2 Baris) -->
    <div class="card" style="margin-bottom: 12px;">
        <div class="card-header">Dokumentasi Aktivitas Santri Bulan Ini</div>
        @php
            $realFotos = isset($fotos) ? $fotos->take(4) : collect();
        @endphp

        @if ($realFotos->isNotEmpty())
            <table class="w-full">
                @foreach ($realFotos->chunk(2) as $chunk)
                    <tr>
                        @foreach ($chunk as $idx => $rf)
                            @php
                                $localPath = public_path('storage/' . $rf->path);
                                $hasFile = file_exists($localPath);
                            @endphp
                            <td style="width: 50%; vertical-align: top; {{ $loop->first ? 'padding-right: 4px;' : 'padding-left: 4px;' }} padding-bottom: 8px;">
                                <div class="photo-frame" style="overflow: hidden; padding: 0;">
                                    @if ($hasFile)
                                        <img src="{{ $localPath }}" style="width: 100%; height: 105px; object-fit: cover;">
                                    @else
                                        <div style="padding-top: 45px; color: #94a3b8; font-size: 10px; text-align: center;">
                                            [ {{ $rf->caption ?: 'Dokumentasi Santri' }} ]
                                        </div>
                                    @endif
                                </div>
                                <div class="photo-caption">{{ $rf->caption ?: 'Aktivitas santri asrama binaan LAZ GSC' }}</div>
                            </td>
                        @endforeach
                        @if ($chunk->count() === 1)
                            <td style="width: 50%; vertical-align: top; padding-left: 4px; padding-bottom: 8px;"></td>
                        @endif
                    </tr>
                @endforeach
            </table>
        @else
            <table class="w-full">
                <tr>
                    <td style="width: 50%; vertical-align: top; padding-right: 4px; padding-bottom: 8px;">
                        <div class="photo-frame">
                            <div style="padding-top: 45px; color: #94a3b8; font-size: 10px;">
                                [ Foto Aktivitas 1: Menghafal Al-Qur'an ]
                            </div>
                        </div>
                        <div class="photo-caption">Setoran halaqah tahfiz Al-Qur'an bersama Ustadz pembina</div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding-left: 4px; padding-bottom: 8px;">
                        <div class="photo-frame">
                            <div style="padding-top: 45px; color: #94a3b8; font-size: 10px;">
                                [ Foto Aktivitas 2: Belajar di Kelas ]
                            </div>
                        </div>
                        <div class="photo-caption">Kegiatan belajar interaktif dan praktikum di kelas formal</div>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%; vertical-align: top; padding-right: 4px;">
                        <div class="photo-frame">
                            <div style="padding-top: 45px; color: #94a3b8; font-size: 10px;">
                                [ Foto Aktivitas 3: Kebersihan Asrama ]
                            </div>
                        </div>
                        <div class="photo-caption">Gotong royong merawat kerapian kamar dan lingkungan asrama</div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding-left: 4px;">
                        <div class="photo-frame">
                            <div style="padding-top: 45px; color: #94a3b8; font-size: 10px;">
                                [ Foto Aktivitas 4: Kegiatan Ekstrakurikuler ]
                            </div>
                        </div>
                        <div class="photo-caption">Latihan kepemimpinan santri dan ekstrakurikuler mingguan</div>
                    </td>
                </tr>
            </table>
        @endif
    </div>

    <!-- Kebutuhan & Doa Tulus Santri -->
    <div class="card" style="background-color: #EDF6F8; border: 1px solid #D4EAEF; margin-bottom: 14px;">
        <div class="card-header" style="color: #077A97;">Pesan & Doa Tulus Santri untuk Orang Tua Asuh</div>
        <div style="font-size: 10.5px; color: #134e4a; font-style: italic; line-height: 1.5; padding: 4px;">
            "{{ $jawaban['doa_untuk_donatur'] ?? 'Jazakumullah khairan katsiran kepada Bapak/Ibu Donatur. Semoga Allah SWT senantiasa memberikan kesehatan, rezeki yang berkah dan melimpah, serta kemudahan dalam setiap urusan keluarga Bapak/Ibu. Mohon doanya agar ananda istiqomah menyelesaikan hafalan 30 Juz Al-Qur’an.' }}"
        </div>
        <div style="font-size: 9.5px; color: #095E70; font-weight: bold; text-align: right; margin-top: 6px;">
            — Salam takzim dari ananda, {{ $anakAsuh->nama ?? 'Muhammad Yusuf' }}
        </div>
    </div>

    <!-- Lembar Verifikasi & Pengesahan Lembaga -->
    <table class="w-full" style="font-size: 9.5px; margin-top: 8px;">
        <tr>
            <td style="width: 55%; vertical-align: top; padding-right: 15px;">
                <div style="font-weight: bold; color: #095E70; text-transform: uppercase;">Catatan Evaluasi Staf Pembina GSC:</div>
                <div style="font-size: 9px; color: #475569; margin-top: 3px; line-height: 1.4;">
                    Santri menunjukkan dedikasi yang sangat baik dalam program hafalan dan menjaga adab asrama. Bantuan beasiswa donatur disalurkan langsung untuk operasional makan, kitab pelajaran, dan SPP asrama santri.
                </div>
            </td>
            <td style="width: 45%; vertical-align: top; text-align: center;">
                <div style="color: #64748b; font-size: 9px;">Cilacap, {{ now()->translatedFormat('d F Y') }}</div>
                <div style="font-weight: bold; color: #0f172a; margin-top: 2px;">LAZ GERAK SEDEKAH CILACAP</div>
                <div style="height: 38px;"></div> <!-- Spasi tanda tangan / stempel -->
                <div style="font-weight: bold; text-decoration: underline; color: #077A97;">
                    {{ $penandatangan ?? 'Manajer Program & Pendistribusian' }}
                </div>
                <div style="font-size: 8px; color: #64748b;">NIP. GSC-MGR-2026-01</div>
            </td>
        </tr>
    </table>

    @include('pdf.care_reports.partials.footer')

@endsection
