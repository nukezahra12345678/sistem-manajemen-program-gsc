<!-- Standard Header for Care Report PDF -->
<table class="header-table w-full" style="border-bottom: 2px solid #077A97; padding-bottom: 10px; margin-bottom: 12px;">
    <tr>
        <td style="width: 170px; vertical-align: middle;">
            @php
                $jpgLogoPath = public_path('images/logo-gsc-pdf.jpg');
                $pngLogoPath = public_path('images/logo-gsc.png');
                $logoSrc = is_file($jpgLogoPath) ? $jpgLogoPath : ((is_file($pngLogoPath) && extension_loaded('gd')) ? $pngLogoPath : null);
            @endphp
            @if ($logoSrc)
                <img src="{{ $logoSrc }}" alt="Logo LAZ GSC" style="height: 44px; width: auto; display: block;">
            @else
                <div class="logo-box">GSC</div>
            @endif
        </td>
        <td style="vertical-align: middle; padding-left: 10px;">
            <div style="font-size: 11px; font-weight: bold; color: #077A97; letter-spacing: 0.4px;">
                LAZ GERAK SEDEKAH CILACAP
            </div>
            <div style="font-size: 8.5px; color: #475569; margin-top: 1px;">
                Program Pemberdayaan &amp; Pengasuhan Yatim Dhuafa
            </div>
            <div style="font-size: 7.5px; color: #64748b; margin-top: 1px;">
                Jl. Sulawesi Puri Tanjung Intan No.B-2, Cilacap Tengah 53224 &bull; www.gsc.or.id
            </div>
        </td>
        <td style="width: 165px; text-align: right; vertical-align: middle;">
            <div style="font-size: 11px; font-weight: bold; color: #0f172a; text-transform: uppercase;">
                {{ $reportTitle ?? 'MONTHLY CARE REPORT' }}
            </div>
            <div style="font-size: 10px; font-weight: 600; color: #077A97; margin-top: 2px;">
                Periode: {{ $periodeLabel ?? now()->translatedFormat('F Y') }}
            </div>
            <div style="font-size: 8px; color: #94a3b8; font-family: monospace; margin-top: 2px;">
                Ref: {{ $refCode ?? 'GSC-CARE-2026' }}
            </div>
        </td>
    </tr>
</table>

