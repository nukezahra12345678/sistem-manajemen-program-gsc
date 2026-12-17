@extends('pdf.care_reports.layout')

@section('content')

    <!-- ======================================================== -->
    <!-- HALAMAN 1: IDENTITAS, SAPAAN & RINGKASAN SOROTAN BULANAN -->
    <!-- ======================================================== -->
    @include('pdf.care_reports.partials.header', [
        'reportTitle' => 'LAPORAN BULANAN ANAK ASUH KELUARGA',
        'periodeLabel' => $periodeLabel ?? now()->translatedFormat('F Y'),
        'refCode' => $refCode ?? 'GSC-B-' . ($anakAsuh->kode ?? 'AA-002'),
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
                        <em>Assalamu’alaikum Warahmatullahi Wabarakatuh.</em> Salam takzim dan doa kami sampaikan untuk Bapak/Ibu sekeluarga. Berkat dukungan dan kepedulian Bapak/Ibu sebagai orang tua asuh, ananda dapat terus bersekolah dan belajar dengan baik bersama keluarganya di rumah.
                    </div>
                </td>
                <td style="width: 120px; text-align: right; vertical-align: middle;">
                    <span class="highlight-badge" style="background-color: #fef3c7; color: #92400e;">Tipe B &bull; Non-Asrama (Keluarga)</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Profil Anak Asuh Card -->
    <div class="card" style="margin-bottom: 14px;">
        <div class="card-header">Biodata & Profil Anak Binaan</div>
        <table class="w-full">
            <tr>
                <!-- Foto Profil Anak -->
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
                        <table style="width: 95px; height: 115px; background-color: #fef3c7; color: #92400e; border-radius: 5px; border: 1px dashed #d97706; text-align: center; margin: 0 auto; border-collapse: collapse;">
                            <tr>
                                <td style="text-align: center; vertical-align: middle;">
                                    <div style="font-size: 22px; font-weight: bold;">{{ strtoupper(substr($anakAsuh->nama ?? 'AB', 0, 2)) }}</div>
                                    <div style="font-size: 8px; color: #92400e; margin-top: 4px;">Foto Terlindungi</div>
                                </td>
                            </tr>
                        </table>
                    @endif
                    <div style="font-size: 8px; color: #64748b; font-family: monospace; margin-top: 4px;">{{ $anakAsuh->kode ?? 'AA-2026-0002' }}</div>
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
                                {{ ($anakAsuh->jenis_kelamin ?? 'P') === 'L' ? 'Laki-laki' : 'Perempuan' }} &bull;
                                {{ $anakAsuh->usia ? $anakAsuh->usia . ' Tahun' : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Sekolah / Madrasah</td>
                            <td style="color: #64748b;">:</td>
                            <td style="font-weight: 600; color: #095E70;">{{ $anakAsuh->sekolah ?? 'Sekolah Formal Binaan' }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Kelas / Tingkat</td>
                            <td style="color: #64748b;">:</td>
                            <td style="color: #334155;">{{ $anakAsuh->kelas ?? 'Tingkat Dasar / Menengah' }}</td>
                        </tr>
                        <tr>
                            <td style="color: #64748b; padding: 2px 0;">Orang Tua / Wali</td>
                            <td style="color: #64748b;">:</td>
                            <td style="color: #334155;">{{ $anakAsuh->wali_nama ?? 'Orang Tua / Wali' }} ({{ $anakAsuh->wali_hubungan ?? 'Wali' }})</td>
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
                                Disusun oleh {{ $laporanPengisi ?? 'Orang Tua / Wali didampingi Staf Pembina GSC' }}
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
                        <div style="font-size: 9px; font-weight: bold; color: #077A97; text-transform: uppercase;">1. Kehadiran Sekolah</div>
                        <div style="font-size: 13px; font-weight: bold; color: #0f172a; margin: 4px 0;">
                            {{ $highlights['sekolah'] ?? 'Kehadiran 100%' }}
                        </div>
                        <div style="font-size: 8.5px; color: #64748b;">
                            {{ $highlights['sekolah_sub'] ?? 'Rajin masuk sekolah dan mengerjakan seluruh tugas belajar' }}
                        </div>
                    </div>
                </td>
                <td style="width: 33.33%; vertical-align: top; padding: 0 2px;">
                    <div class="highlight-col">
                        <div style="font-size: 9px; font-weight: bold; color: #077A97; text-transform: uppercase;">2. Mengaji & Ibadah</div>
                        <div style="font-size: 13px; font-weight: bold; color: #0f172a; margin: 4px 0;">
                            {{ $highlights['ibadah'] ?? 'Rutin TPQ' }}
                        </div>
                        <div style="font-size: 8.5px; color: #64748b;">
                            {{ $highlights['ibadah_sub'] ?? 'Tertib mengaji sore hari di mushola lingkungan sekitar' }}
                        </div>
                    </div>
                </td>
                <td style="width: 33.33%; vertical-align: top; padding-left: 4px;">
                    <div class="highlight-col">
                        <div style="font-size: 9px; font-weight: bold; color: #077A97; text-transform: uppercase;">3. Budi Pekerti</div>
                        <div style="font-size: 13px; font-weight: bold; color: #0f172a; margin: 4px 0;">
                            {{ $highlights['budi_pekerti'] ?? 'Berbakti & Rajin' }}
                        </div>
                        <div style="font-size: 8.5px; color: #64748b;">
                            {{ $highlights['budi_pekerti_sub'] ?? 'Membantu pekerjaan orang tua di rumah dan rukun dengan saudara' }}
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
        'reportTitle' => 'LEMBAR CAPAIAN BULANAN (TIPE B)',
        'periodeLabel' => $periodeLabel ?? now()->translatedFormat('F Y'),
        'refCode' => $refCode ?? 'GSC-B-' . ($anakAsuh->kode ?? 'AA-002'),
    ])

    <!-- Bagian 1: Pendidikan & Kehadiran di Sekolah -->
    <div class="card" style="margin-bottom: 10px;">
        <div class="card-header">1. Pendidikan & Kehadiran di Sekolah</div>
        <table class="w-full" style="font-size: 10px;">
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="width: 45%; padding: 4px 0; color: #475569;">Tingkat Kehadiran Masuk Sekolah</td>
                <td style="width: 55%; padding: 4px 0; font-weight: bold; color: #095E70;">
                    {{ $jawaban['kehadiran_sekolah'] ?? '98' }}% Kehadiran
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 4px 0; color: #475569;">Nilai Tugas & Ulangan Harian</td>
                <td style="padding: 4px 0; font-weight: bold; color: #0f172a;">
                    {{ $jawaban['nilai_tugas_ulangan'] ?? 'Nilai rata-rata 86, tuntas seluruh mata pelajaran' }}
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 4px 0; color: #475569;">Mata Pelajaran yang Paling Disukai</td>
                <td style="padding: 4px 0; color: #0f172a;">
                    {{ $jawaban['pelajaran_favorit'] ?? 'IPA dan Matematika' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569;">Aktivitas Ekstrakurikuler / Kegiatan Positif</td>
                <td style="padding: 4px 0; color: #334155;">
                    {{ $jawaban['aktivitas_positif_sekolah'] ?? 'Aktif mengikuti kegiatan kepramukaan dan kelompok belajar' }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Bagian 2: Ibadah & Pembiasaan Rumah -->
    <div class="card" style="margin-bottom: 10px;">
        <div class="card-header">2. Ibadah Harian & Pembiasaan Islami di Rumah</div>
        <table class="w-full" style="font-size: 10px;">
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="width: 45%; padding: 4px 0; color: #475569;">Pelaksanaan Shalat Fardhu 5 Waktu</td>
                <td style="width: 55%; padding: 4px 0;">
                    <span class="tag-pill" style="background-color: #ecfdf5; color: #065f46;">
                        {{ $jawaban['shalat_lima_waktu'] ?? 'Tertib 5 Waktu Mandiri' }}
                    </span>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 4px 0; color: #475569;">Capaian Belajar Al-Qur'an / TPQ</td>
                <td style="padding: 4px 0; font-weight: bold; color: #095E70;">
                    {{ $jawaban['capaian_mengaji'] ?? 'Juz 30 (Hafal QS. An-Naba s/d Al-Infitar)' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569;">Adab & Membantu Orang Tua di Rumah</td>
                <td style="padding: 4px 0; color: #0f172a; font-weight: 500;">
                    {{ $jawaban['bantu_orang_tua'] ?? 'Sangat Rajin Membantu Ibu Merawat Rumah' }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Bagian 3: Kondisi Kesehatan & Tumbuh Kembang -->
    <div class="card" style="margin-bottom: 10px;">
        <div class="card-header">3. Kondisi Kesehatan & Tumbuh Kembang</div>
        <table class="w-full" style="font-size: 10px;">
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="width: 45%; padding: 4px 0; color: #475569;">Kondisi Kesehatan Anak Bulan Ini</td>
                <td style="width: 55%; padding: 4px 0; font-weight: bold; color: #0f172a;">
                    {{ $jawaban['kesehatan_anak'] ?? 'Sehat, Ceria & Aktif' }}
                </td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569;">Pola Makan & Asupan Gizi</td>
                <td style="padding: 4px 0; color: #334155;">
                    {{ $jawaban['pola_makan'] ?? 'Nafsu makan baik, teratur makan 3 kali sehari' }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Bagian 4: Kebutuhan Sekolah -->
    <div class="card">
        <div class="card-header">4. Kebutuhan Belajar & Pendukung Sekolah</div>
        <table class="w-full" style="font-size: 10px;">
            <tr>
                <td style="width: 45%; padding: 4px 0; color: #475569;">Perlengkapan Belajar yang Diperlukan</td>
                <td style="width: 55%; padding: 4px 0; color: #0f172a; font-weight: 500;">
                    {{ $jawaban['kebutuhan_sekolah'] ?? 'Buku paket semester genap dan tas sekolah baru' }}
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
        'reportTitle' => 'DOKUMENTASI & DOA ANAK ASUH',
        'periodeLabel' => $periodeLabel ?? now()->translatedFormat('F Y'),
        'refCode' => $refCode ?? 'GSC-B-' . ($anakAsuh->kode ?? 'AA-002'),
    ])

    <!-- Galeri Foto Dokumentasi Aktivitas (Grid 2 Kolom x 2 Baris) -->
    <div class="card" style="margin-bottom: 12px;">
        <div class="card-header">Dokumentasi Aktivitas Belajar & Keseharian</div>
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
                                <div class="photo-caption">{{ $rf->caption ?: 'Aktivitas belajar dan keseharian anak asuh' }}</div>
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
                                [ Foto Aktivitas 1: Belajar di Rumah ]
                            </div>
                        </div>
                        <div class="photo-caption">Belajar dan mengerjakan tugas PR sekolah di rumah bersama keluarga</div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding-left: 4px; padding-bottom: 8px;">
                        <div class="photo-frame">
                            <div style="padding-top: 45px; color: #94a3b8; font-size: 10px;">
                                [ Foto Aktivitas 2: Mengaji di TPQ ]
                            </div>
                        </div>
                        <div class="photo-caption">Kegiatan mengaji rutin Al-Qur'an dan bimbingan akhlak di TPQ</div>
                    </td>
                </tr>
                <tr>
                    <td style="width: 50%; vertical-align: top; padding-right: 4px;">
                        <div class="photo-frame">
                            <div style="padding-top: 45px; color: #94a3b8; font-size: 10px;">
                                [ Foto Aktivitas 3: Aktivitas di Sekolah ]
                            </div>
                        </div>
                        <div class="photo-caption">Mengikuti kegiatan ekstrakurikuler dan upacara bendera sekolah</div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding-left: 4px;">
                        <div class="photo-frame">
                            <div style="padding-top: 45px; color: #94a3b8; font-size: 10px;">
                                [ Foto Aktivitas 4: Penyaluran Beasiswa ]
                            </div>
                        </div>
                        <div class="photo-caption">Pendampingan rutin tim program GSC bersama orang tua anak asuh</div>
                    </td>
                </tr>
            </table>
        @endif
    </div>

    <!-- Kebutuhan & Pesan Tulus Anak -->
    <div class="card" style="background-color: #EDF6F8; border: 1px solid #D4EAEF; margin-bottom: 14px;">
        <div class="card-header" style="color: #077A97;">Pesan & Doa Tulus Anak untuk Orang Tua Asuh</div>
        <div style="font-size: 10.5px; color: #134e4a; font-style: italic; line-height: 1.5; padding: 4px;">
            "{{ $jawaban['pesan_untuk_donatur'] ?? 'Terima kasih banyak Bapak/Ibu Donatur atas bantuan biaya sekolah untuk ananda. Semoga Allah membalas segala kebaikan Bapak/Ibu dengan keberkahan rizki, kesehatan yang berlimpah, dan kebahagiaan dunia akhirat. Ananda berjanji akan terus belajar dengan sungguh-sungguh agar kelak bisa berbakti.' }}"
        </div>
        <div style="font-size: 9.5px; color: #095E70; font-weight: bold; text-align: right; margin-top: 6px;">
            — Salam hangat dan terima kasih dari ananda, {{ $anakAsuh->nama ?? 'Aisyah Putri' }}
        </div>
    </div>

    <!-- Lembar Verifikasi & Pengesahan Lembaga -->
    <table class="w-full" style="font-size: 9.5px; margin-top: 8px;">
        <tr>
            <td style="width: 55%; vertical-align: top; padding-right: 15px;">
                <div style="font-weight: bold; color: #095E70; text-transform: uppercase;">Catatan Evaluasi Staf Pembina GSC:</div>
                <div style="font-size: 9px; color: #475569; margin-top: 3px; line-height: 1.4;">
                    Anak asuh sangat rajin belajar dan berprestasi di kelasnya. Bantuan bulanan dari donatur telah diserahkan langsung untuk pemenuhan kebutuhan SPP, seragam, dan uang saku harian sekolah anak.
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
