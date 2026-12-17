<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $meta['title'] ?? 'Laporan Penyaluran Bantuan LAZ GSC' }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #1e293b;
            line-height: 1.4;
            margin: 15mm 15mm;
        }
        .header {
            border-bottom: 2px solid #077A97;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-title {
            font-size: 15pt;
            font-weight: bold;
            color: #077A97;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header-subtitle {
            font-size: 10pt;
            color: #077A97;
            font-weight: 600;
            margin: 2px 0 0 0;
        }
        .header-address {
            font-size: 8pt;
            color: #64748b;
            margin-top: 4px;
        }
        .report-title-box {
            text-align: center;
            margin: 15px 0 20px 0;
        }
        .report-title {
            font-size: 13pt;
            font-weight: bold;
            color: #0f172a;
            text-decoration: underline;
            margin: 0 0 6px 0;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 15px;
            font-size: 8.5pt;
            color: #475569;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data-table th {
            background-color: #077A97;
            color: #ffffff;
            font-weight: bold;
            padding: 7px 6px;
            font-size: 8.5pt;
            text-align: center;
            border: 1px solid #095E70;
        }
        table.data-table td {
            padding: 6px 6px;
            font-size: 8.5pt;
            border: 1px solid #cbd5e1;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #F1F6F7;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .total-row td {
            background-color: #EDF6F8 !important;
            color: #095E70;
            font-weight: bold;
            border-top: 2px solid #077A97;
        }
        .notes-box {
            margin-top: 6px;
            margin-bottom: 24px;
            padding: 8px 12px;
            background-color: #F8FAFC;
            border-left: 3px solid #077A97;
            font-size: 8pt;
            color: #475569;
            line-height: 1.45;
        }
        .signature-wrapper {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }
        .signature-box {
            width: 240px;
            text-align: center;
            font-size: 9pt;
            vertical-align: top;
        }
        .signature-space {
            height: 62px;
        }
    </style>
</head>
<body>
    <!-- Institutional Kop Header -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 210px; vertical-align: middle;">
                    @if (! empty($logoDataUri))
                        <img src="{{ $logoDataUri }}" alt="Logo LAZ GSC" style="height: 54px; width: auto; display: block;">
                    @else
                        <div style="background-color: #0d9488; color: #ffffff; font-weight: bold; font-size: 14pt; text-align: center; padding: 10px 4px; border-radius: 6px;">
                            GSC
                        </div>
                    @endif
                </td>
                <td style="vertical-align: middle; padding-left: 14px; border-left: 1px solid #cbd5e1;">
                    <p class="header-subtitle" style="margin: 0;">Sistem Informasi Penyaluran Bantuan Umat</p>
                    <p class="header-address" style="margin-top: 4px;">
                        Jl. Sulawesi Puri Tanjung Intan No.B-2, Karang Lor, Gunungsimping, Kec. Cilacap Tengah, Kabupaten Cilacap, Jawa Tengah 53224<br>
                        Website: www.gsc.or.id
                    </p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Title & Period Box -->
    <div class="report-title-box">
        <h2 class="report-title">{{ $meta['title'] ?? 'REKAPITULASI PENYALURAN BANTUAN PROGRAM' }}</h2>
        <p style="font-size: 9pt; color: #475569; margin: 0;">
            Periode: <strong>{{ $meta['periode'] ?? 'Semua Periode' }}</strong> &bull; Program: <strong>{{ $meta['program'] ?? 'Semua Program' }}</strong>
        </p>
    </div>

    @php
        $isByName = ! empty($meta['is_by_name']);
    @endphp

    <!-- Metadata -->
    <table class="meta-table">
        <tr>
            <td style="width: 50%;">Dicetak pada: {{ $generatedAt }} WIB</td>
            <td style="width: 50%; text-align: right;">Sifat Dokumen: <strong>{{ $isByName ? 'Rekapitulasi By Name Program' : 'Ringkasan Eksekutif (Agregat)' }}</strong></td>
        </tr>
    </table>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $idx => $val)
                        @php
                            $isAlignRight = in_array($idx, [6, 7], true);
                            $isCenter = $isByName
                                ? in_array($idx, [0, 1, 4, 5], true)
                                : in_array($idx, [1, 2, 3, 4, 5], true);
                        @endphp
                        <td class="{{ $isCenter ? 'text-center' : ($isAlignRight ? 'text-right' : '') }}">
                            @if (in_array($idx, [6, 7], true) && is_numeric($val))
                                Rp {{ number_format($val, 0, ',', '.') }}
                            @else
                                {{ $val }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="text-center" style="padding: 20px;">
                        Tidak ada data penyaluran bantuan pada periode yang dipilih.
                    </td>
                </tr>
            @endforelse

            @if (! empty($totals))
                <tr class="total-row">
                    @if ($isByName)
                        <td colspan="6" class="font-bold text-right">TOTAL ({{ number_format($totals['total_pengajuan'] ?? 0, 0, ',', '.') }} Pengajuan)</td>
                        <td class="font-bold text-right">Rp {{ number_format($totals['total_nilai_disetujui'] ?? 0, 0, ',', '.') }}</td>
                        <td class="font-bold text-right">Rp {{ number_format($totals['total_nilai_realisasi'] ?? 0, 0, ',', '.') }}</td>
                    @else
                        <td class="font-bold text-center">TOTAL</td>
                        <td class="font-bold text-center">{{ number_format($totals['total_pengajuan'] ?? 0, 0, ',', '.') }}</td>
                        <td class="font-bold text-center">{{ number_format($totals['total_diproses'] ?? 0, 0, ',', '.') }}</td>
                        <td class="font-bold text-center">{{ number_format($totals['total_disetujui'] ?? 0, 0, ',', '.') }}</td>
                        <td class="font-bold text-center">{{ number_format($totals['total_ditolak'] ?? 0, 0, ',', '.') }}</td>
                        <td class="font-bold text-center">{{ number_format($totals['total_selesai'] ?? 0, 0, ',', '.') }}</td>
                        <td class="font-bold text-right">Rp {{ number_format($totals['total_nilai_disetujui'] ?? 0, 0, ',', '.') }}</td>
                        <td class="font-bold text-right">Rp {{ number_format($totals['total_nilai_realisasi'] ?? 0, 0, ',', '.') }}</td>
                    @endif
                </tr>
            @endif
        </tbody>
    </table>

    <!-- Catatan (terpisah di atas tanda tangan) -->
    <div class="notes-box">
        <strong>Catatan:</strong><br>
        Laporan ini disusun secara otomatis oleh Sistem Informasi Penyaluran Bantuan LAZ Gerak Sedekah Cilacap.
        @if ($isByName)
            Demi kepatuhan privasi mustahik, data pribadi sensitif seperti NIK, No. KK, dan nomor telepon tidak ditampilkan dalam laporan ini.
        @else
            Demi kepatuhan privasi mustahik, data pribadi penerima bantuan tidak ditampilkan dalam laporan eksekutif ini.
        @endif
    </div>

    <!-- Tanda Tangan (bagian bawah kanan) -->
    <table class="signature-wrapper">
        <tr>
            <td></td>
            <td class="signature-box">
                <p style="margin: 0;">Cilacap, {{ $printedDate ?? now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') }}</p>
                <p style="font-weight: bold; margin: 4px 0 0 0;">Manajer Program LAZ GSC</p>
                <div class="signature-space"></div>
                <p style="font-weight: bold; text-decoration: underline; margin: 0;">Jaka Mentari</p>
            </td>
        </tr>
    </table>
</body>
</html>
