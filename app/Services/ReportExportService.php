<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;
use ZipArchive;

class ReportExportService
{
    /**
     * Generate Native OpenXML Excel (.xlsx) file and return file path.
     *
     * @param array $headers Column headers
     * @param array $rows 2D array of rows
     * @param array $meta Report title and filter metadata
     * @return string Path to temporary .xlsx file
     */
    public function generateExcel(array $headers, array $rows, array $meta = []): string
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'gsc_report_') . '.xlsx';

        $zip = new ZipArchive();
        if ($zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat arsip ZIP untuk file Excel.');
        }

        // [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // _rels/.rels
        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
        $zip->addFromString('_rels/.rels', $rootRels);

        // xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // xl/workbook.xml
        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Laporan Program" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';
        $zip->addFromString('xl/workbook.xml', $workbook);

        // Detect currency columns (header contains 'Rp' or 'Nilai' or 'Nominal')
        $currencyCols = [];
        foreach ($headers as $idx => $header) {
            $h = strtolower((string) $header);
            $currencyCols[$idx] = str_contains($h, '(rp)') || str_contains($h, 'nilai') || str_contains($h, 'nominal');
        }

        // Calculate optimal column widths
        $colCount = max(1, count($headers));
        $lastColLetter = $this->getColumnLetter($colCount - 1);
        $colWidths = [];
        for ($i = 0; $i < $colCount; $i++) {
            $maxLen = mb_strlen((string) ($headers[$i] ?? ''));
            foreach ($rows as $r) {
                $val = $r[$i] ?? '';
                if (is_numeric($val) && ! is_string($val)) {
                    $formatted = ($currencyCols[$i] ?? false)
                        ? 'Rp ' . number_format((float) $val, 0, ',', '.')
                        : number_format((float) $val, 0, ',', '.');
                    $len = mb_strlen($formatted);
                } else {
                    $len = mb_strlen((string) $val);
                }
                if ($len > $maxLen) {
                    $maxLen = $len;
                }
            }
            $headerLower = strtolower(trim((string) ($headers[$i] ?? '')));
            if ($headerLower === 'no') {
                $colWidths[$i] = 7;
            } elseif (str_contains($headerLower, 'nama')) {
                $colWidths[$i] = max(26, min(42, $maxLen + 5));
            } elseif ($currencyCols[$i] ?? false) {
                $colWidths[$i] = max(22, min(30, $maxLen + 5));
            } else {
                $colWidths[$i] = max(14, min(26, $maxLen + 4));
            }
        }

        // xl/styles.xml (executive teal theme, borders, zebra rows, Rupiah & integer formats)
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="#,##0"/>'
            . '<numFmt numFmtId="165" formatCode="&quot;Rp &quot;#,##0"/>'
            . '</numFmts>'
            . '<fonts count="6">'
            . '<font><sz val="10"/><color rgb="FF0F172A"/><name val="Segoe UI"/></font>'                     // 0: Normal
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>'                // 1: Header White Bold
            . '<font><b/><sz val="14"/><color rgb="FF077A97"/><name val="Segoe UI"/></font>'                // 2: Title Primary #077A97 14pt
            . '<font><i/><sz val="9"/><color rgb="FF475569"/><name val="Segoe UI"/></font>'                 // 3: Meta Italic Slate
            . '<font><b/><sz val="10"/><color rgb="FF095E70"/><name val="Segoe UI"/></font>'                // 4: Total Row Bold #095E70
            . '<font><b/><sz val="10"/><color rgb="FF0F172A"/><name val="Segoe UI"/></font>'                // 5: Bold Dark
            . '</fonts>'
            . '<fills count="5">'
            . '<fill><patternFill patternType="none"/></fill>'                                              // 0: None
            . '<fill><patternFill patternType="gray125"/></fill>'                                           // 1: Gray125 (reserved)
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF077A97"/></patternFill></fill>'       // 2: Header Primary #077A97
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F6F7"/></patternFill></fill>'       // 3: Zebra #F1F6F7
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEDF6F8"/></patternFill></fill>'       // 4: Total Soft Primary #EDF6F8
            . '</fills>'
            . '<borders count="4">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'                                  // 0: None
            . '<border>'                                                                                    // 1: Thin Slate Grid
            . '<left style="thin"><color rgb="FFE2E8F0"/></left>'
            . '<right style="thin"><color rgb="FFE2E8F0"/></right>'
            . '<top style="thin"><color rgb="FFE2E8F0"/></top>'
            . '<bottom style="thin"><color rgb="FFE2E8F0"/></bottom>'
            . '</border>'
            . '<border>'                                                                                    // 2: Header Border
            . '<left style="thin"><color rgb="FF095E70"/></left>'
            . '<right style="thin"><color rgb="FF095E70"/></right>'
            . '<top style="thin"><color rgb="FF077A97"/></top>'
            . '<bottom style="medium"><color rgb="FF095E70"/></bottom>'
            . '</border>'
            . '<border>'                                                                                    // 3: Total Row Border
            . '<left style="thin"><color rgb="FFD4EAEF"/></left>'
            . '<right style="thin"><color rgb="FFD4EAEF"/></right>'
            . '<top style="medium"><color rgb="FF077A97"/></top>'
            . '<bottom style="double"><color rgb="FF077A97"/></bottom>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="13">'
            // 0: Default
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            // 1: Table Header (Teal bg, white bold, centered, wrap)
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            // 2: Report Title
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 3: Meta Subtitle
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 4: Data Text (white bg)
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            // 5: Data Integer (white bg, center)
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 6: Data Currency Rp (white bg, right)
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 7: Data Text (zebra bg)
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            // 8: Data Integer (zebra bg, center)
            . '<xf numFmtId="164" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 9: Data Currency Rp (zebra bg, right)
            . '<xf numFmtId="165" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            // 10: Total Text (soft teal bg, bold)
            . '<xf numFmtId="0" fontId="4" fillId="4" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            // 11: Total Integer (soft teal bg, bold, center)
            . '<xf numFmtId="164" fontId="4" fillId="4" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            // 12: Total Currency Rp (soft teal bg, bold, right)
            . '<xf numFmtId="165" fontId="4" fillId="4" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // xl/worksheets/sheet1.xml
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<cols>';

        for ($i = 0; $i < $colCount; $i++) {
            $colNum = $i + 1;
            $width = number_format($colWidths[$i], 2, '.', '');
            $sheetXml .= '<col min="' . $colNum . '" max="' . $colNum . '" width="' . $width . '" customWidth="1"/>';
        }
        $sheetXml .= '</cols><sheetData>';

        $rowIndex = 1;
        $mergeCells = [];

        // Title row
        $reportTitle = htmlspecialchars($meta['title'] ?? 'Laporan Penyaluran Bantuan LAZ Gerak Sedekah Cilacap', ENT_XML1);
        $sheetXml .= '<row r="' . $rowIndex . '" ht="26" customHeight="1">';
        $sheetXml .= '<c r="A' . $rowIndex . '" t="inlineStr" s="2"><is><t>' . $reportTitle . '</t></is></c>';
        $sheetXml .= '</row>';
        if ($colCount > 1) {
            $mergeCells[] = "A{$rowIndex}:{$lastColLetter}{$rowIndex}";
        }
        $rowIndex++;

        // Period & Program metadata row
        $periodText = trim((string) ($meta['periode'] ?? 'Semua Periode'));
        $programText = trim((string) ($meta['program'] ?? ''));
        $metaLine = 'Periode: ' . $periodText . ($programText !== '' ? '   |   Program: ' . $programText : '');
        $sheetXml .= '<row r="' . $rowIndex . '" ht="18" customHeight="1">';
        $sheetXml .= '<c r="A' . $rowIndex . '" t="inlineStr" s="3"><is><t>' . htmlspecialchars($metaLine, ENT_XML1) . '</t></is></c>';
        $sheetXml .= '</row>';
        if ($colCount > 1) {
            $mergeCells[] = "A{$rowIndex}:{$lastColLetter}{$rowIndex}";
        }
        $rowIndex++;

        // Timestamp row
        $printedAt = 'Dicetak pada: ' . now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB — LAZ Gerak Sedekah Cilacap';
        $sheetXml .= '<row r="' . $rowIndex . '" ht="16" customHeight="1">';
        $sheetXml .= '<c r="A' . $rowIndex . '" t="inlineStr" s="3"><is><t>' . htmlspecialchars($printedAt, ENT_XML1) . '</t></is></c>';
        $sheetXml .= '</row>';
        if ($colCount > 1) {
            $mergeCells[] = "A{$rowIndex}:{$lastColLetter}{$rowIndex}";
        }
        $rowIndex++;

        // Empty separator row
        $sheetXml .= '<row r="' . $rowIndex . '" ht="10" customHeight="1"/>';
        $rowIndex++;

        // Headers row
        $sheetXml .= '<row r="' . $rowIndex . '" ht="28" customHeight="1">';
        $colIndex = 0;
        foreach ($headers as $header) {
            $colLetter = $this->getColumnLetter($colIndex);
            $sheetXml .= '<c r="' . $colLetter . $rowIndex . '" t="inlineStr" s="1"><is><t>' . htmlspecialchars((string) $header, ENT_XML1) . '</t></is></c>';
            $colIndex++;
        }
        $sheetXml .= '</row>';
        $rowIndex++;

        // Data rows
        $dataIdx = 0;
        foreach ($rows as $row) {
            $firstCell = strtoupper(trim((string) ($row[0] ?? '')));
            $isTotalRow = str_starts_with($firstCell, 'TOTAL');
            $isZebra = ! $isTotalRow && ($dataIdx % 2 === 1);
            $rowHeight = $isTotalRow ? 25 : 22;

            $sheetXml .= '<row r="' . $rowIndex . '" ht="' . $rowHeight . '" customHeight="1">';
            $colIndex = 0;
            foreach ($row as $val) {
                $colLetter = $this->getColumnLetter($colIndex);
                $isCurrency = $currencyCols[$colIndex] ?? false;

                if (is_numeric($val) && ! is_string($val)) {
                    if ($isTotalRow) {
                        $styleId = $isCurrency ? 12 : 11;
                    } elseif ($isZebra) {
                        $styleId = $isCurrency ? 9 : 8;
                    } else {
                        $styleId = $isCurrency ? 6 : 5;
                    }
                    $sheetXml .= '<c r="' . $colLetter . $rowIndex . '" s="' . $styleId . '"><v>' . $val . '</v></c>';
                } else {
                    $styleId = $isTotalRow ? 10 : ($isZebra ? 7 : 4);
                    $sheetXml .= '<c r="' . $colLetter . $rowIndex . '" t="inlineStr" s="' . $styleId . '"><is><t>' . htmlspecialchars((string) $val, ENT_XML1) . '</t></is></c>';
                }
                $colIndex++;
            }
            $sheetXml .= '</row>';
            $rowIndex++;
            $dataIdx++;
        }

        $sheetXml .= '</sheetData>';

        if (! empty($mergeCells)) {
            $sheetXml .= '<mergeCells count="' . count($mergeCells) . '">';
            foreach ($mergeCells as $ref) {
                $sheetXml .= '<mergeCell ref="' . $ref . '"/>';
            }
            $sheetXml .= '</mergeCells>';
        }

        // Landscape A4, fit to 1 page wide for crisp Excel printing
        $sheetXml .= '<pageMargins left="0.5" right="0.5" top="0.6" bottom="0.6" header="0.3" footer="0.3"/>';
        $sheetXml .= '<pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/>';
        $sheetXml .= '</worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();

        return $tempFile;
    }

    /**
     * Generate PDF using DomPDF.
     */
    public function generatePdf(array $headers, array $rows, array $meta = [], ?array $totals = null): \Barryvdh\DomPDF\PDF
    {
        $nowWib = now()->timezone('Asia/Jakarta')->locale('id');

        $logoDataUri = null;
        $jpgLogoPath = public_path('images/logo-gsc-pdf.jpg');
        $pngLogoPath = public_path('images/logo-gsc.png');
        if (is_file($jpgLogoPath)) {
            $logoDataUri = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($jpgLogoPath));
        } elseif (is_file($pngLogoPath) && extension_loaded('gd')) {
            $logoDataUri = 'data:image/png;base64,' . base64_encode(file_get_contents($pngLogoPath));
        }

        return Pdf::loadView('manager.reports.pdf', [
            'headers' => $headers,
            'rows' => $rows,
            'meta' => $meta,
            'totals' => $totals,
            'generatedAt' => $nowWib->translatedFormat('d F Y H:i'),
            'printedDate' => $nowWib->translatedFormat('d F Y'),
            'logoDataUri' => $logoDataUri,
        ])->setPaper('a4', 'landscape');
    }

    /**
     * Convert 0-indexed column integer to Excel column letter (A, B, C, ... Z, AA, etc.)
     */
    protected function getColumnLetter(int $colIndex): string
    {
        $letter = '';
        while ($colIndex >= 0) {
            $letter = chr($colIndex % 26 + 65) . $letter;
            $colIndex = intdiv($colIndex, 26) - 1;
        }

        return $letter;
    }
}
