<?php

namespace App\Services\Export;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class SimpleXlsxExporter
{
    /**
     * Membuat dan mengunduh file XLSX dengan format rapi, lebar kolom proporsional, dan gaya tabel profesional.
     *
     * @param  string  $filename  Nama file unduhan (misal: 'laporan-transaksi-20261125.xlsx')
     * @param  string  $sheetTitle  Nama sheet (misal: 'Laporan Transaksi')
     * @param  array<int|string, string>  $headers  Label header kolom
     * @param  iterable<int, array<int, mixed>>  $rows  Data baris tabel
     * @param  array<int|string, int|float>  $columnWidths  Lebar khusus per kolom (opsional)
     * @param  array<int, mixed>|null  $summary  Baris total/rekapitulasi di akhir tabel (opsional)
     * @param  string|null  $title  Judul laporan di atas tabel (opsional)
     * @param  string|null  $subtitle  Subjudul / periode / keterangan cetak (opsional)
     */
    public static function download(
        string $filename,
        string $sheetTitle,
        array $headers,
        iterable $rows,
        array $columnWidths = [],
        ?array $summary = null,
        ?string $title = null,
        ?string $subtitle = null,
    ): BinaryFileResponse {
        $tempPath = tempnam(sys_get_temp_dir(), 'vy_xlsx_');
        self::createXlsx($tempPath, $sheetTitle, $headers, $rows, $columnWidths, $summary, $title, $subtitle);

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Pragma' => 'public',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Membangun file arsip XLSX OpenXML murni dengan PHP ZipArchive.
     */
    public static function createXlsx(
        string $filePath,
        string $sheetTitle,
        array $headers,
        iterable $rows,
        array $columnWidths = [],
        ?array $summary = null,
        ?string $title = null,
        ?string $subtitle = null,
    ): void {
        $zip = new ZipArchive;
        if ($zip->open($filePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException("Gagal membuat arsip XLSX di {$filePath}");
        }

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'.
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'.
            '<Default Extension="xml" ContentType="application/xml"/>'.
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'.
            '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'.
            '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'.
            '</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'.
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'.
            '</Relationships>';
        $zip->addFromString('_rels/.rels', $rels);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'.
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'.
            '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'.
            '</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $cleanSheetTitle = htmlspecialchars(mb_substr($sheetTitle ?: 'Data', 0, 31), ENT_XML1, 'UTF-8');
        $wb = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'.
            '<sheets><sheet name="'.$cleanSheetTitle.'" sheetId="1" r:id="rId1"/></sheets>'.
            '</workbook>';
        $zip->addFromString('xl/workbook.xml', $wb);

        // 5. xl/styles.xml
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'.
            '<numFmts count="1">'.
            '<numFmt numFmtId="164" formatCode="#,##0"/>'.
            '</numFmts>'.
            '<fonts count="5">'.
            '<font><sz val="11"/><name val="Calibri"/><color rgb="FF1E293B"/></font>'. // 0: Regular
            '<font><b/><sz val="11"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'. // 1: Header White Bold
            '<font><b/><sz val="15"/><name val="Calibri"/><color rgb="FF0F172A"/></font>'. // 2: Title Bold 15pt
            '<font><sz val="10"/><name val="Calibri"/><color rgb="FF64748B"/></font>'. // 3: Subtitle Muted
            '<font><b/><sz val="11"/><name val="Calibri"/><color rgb="FF0F172A"/></font>'. // 4: Summary Bold
            '</fonts>'.
            '<fills count="5">'.
            '<fill><patternFill patternType="none"/></fill>'. // 0
            '<fill><patternFill patternType="gray125"/></fill>'. // 1
            '<fill><patternFill patternType="solid"><fgColor rgb="FF1E293B"/><bgColor indexed="64"/></patternFill></fill>'. // 2: Dark Slate Header #1E293B
            '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>'. // 3: Zebra Row #F8FAFC
            '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/><bgColor indexed="64"/></patternFill></fill>'. // 4: Summary Row #F1F5F9
            '</fills>'.
            '<borders count="3">'.
            '<border><left/><right/><top/><bottom/></border>'. // 0: None
            '<border>'. // 1: Thin Grid
            '<left style="thin"><color rgb="FFCBD5E1"/></left>'.
            '<right style="thin"><color rgb="FFCBD5E1"/></right>'.
            '<top style="thin"><color rgb="FFCBD5E1"/></top>'.
            '<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'.
            '</border>'.
            '<border>'. // 2: Summary Border
            '<left style="thin"><color rgb="FFCBD5E1"/></left>'.
            '<right style="thin"><color rgb="FFCBD5E1"/></right>'.
            '<top style="thin"><color rgb="FF94A3B8"/></top>'.
            '<bottom style="double"><color rgb="FF0F172A"/></bottom>'.
            '</border>'.
            '</borders>'.
            '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'.
            '<cellXfs count="13">'.
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'. // 0: Default
            '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>'. // 1: Title
            '<xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1"/>'. // 2: Subtitle
            '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'. // 3: Header
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'. // 4: Body Left
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'. // 5: Body Center
            '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'. // 6: Body Number
            '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'. // 7: Zebra Left
            '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'. // 8: Zebra Center
            '<xf numFmtId="164" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'. // 9: Zebra Number
            '<xf numFmtId="0" fontId="4" fillId="4" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'. // 10: Summary Left
            '<xf numFmtId="0" fontId="4" fillId="4" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'. // 11: Summary Center
            '<xf numFmtId="164" fontId="4" fillId="4" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyNumberFormat="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'. // 12: Summary Number
            '</cellXfs>'.
            '</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. xl/worksheets/sheet1.xml
        $colCount = count($headers);
        $colXml = '<cols>';
        for ($i = 0; $i < $colCount; $i++) {
            $colNum = $i + 1;
            $width = $columnWidths[$i] ?? $columnWidths[self::colLetter($i)] ?? 18;
            $colXml .= '<col min="'.$colNum.'" max="'.$colNum.'" width="'.$width.'" customWidth="1"/>';
        }
        $colXml .= '</cols>';

        $sheetData = '<sheetData>';
        $currentRow = 1;

        // Render Title Block
        if ($title !== null) {
            $escapedTitle = htmlspecialchars($title, ENT_XML1, 'UTF-8');
            $sheetData .= '<row r="'.$currentRow.'" ht="30" customHeight="1">';
            $sheetData .= '<c r="A'.$currentRow.'" s="1" t="inlineStr"><is><t>'.$escapedTitle.'</t></is></c>';
            $sheetData .= '</row>';
            $currentRow++;

            if ($subtitle !== null) {
                $escapedSub = htmlspecialchars($subtitle, ENT_XML1, 'UTF-8');
                $sheetData .= '<row r="'.$currentRow.'" ht="20" customHeight="1">';
                $sheetData .= '<c r="A'.$currentRow.'" s="2" t="inlineStr"><is><t>'.$escapedSub.'</t></is></c>';
                $sheetData .= '</row>';
                $currentRow++;
            }

            // Spacer row
            $sheetData .= '<row r="'.$currentRow.'" ht="10" customHeight="1"></row>';
            $currentRow++;
        }

        // Render Header Row
        $sheetData .= '<row r="'.$currentRow.'" ht="28" customHeight="1">';
        foreach (array_values($headers) as $colIdx => $headerText) {
            $cellRef = self::colLetter($colIdx).$currentRow;
            $sheetData .= '<c r="'.$cellRef.'" s="3" t="inlineStr"><is><t>'.htmlspecialchars((string) $headerText, ENT_XML1, 'UTF-8').'</t></is></c>';
        }
        $sheetData .= '</row>';
        $currentRow++;

        // Render Data Rows
        $dataIndex = 0;
        foreach ($rows as $row) {
            $isZebra = ($dataIndex % 2 === 1);
            $sheetData .= '<row r="'.$currentRow.'" ht="22" customHeight="1">';
            $colValues = array_values((array) $row);

            foreach ($colValues as $colIdx => $val) {
                $cellRef = self::colLetter($colIdx).$currentRow;

                if ($val === null || $val === '') {
                    $style = $isZebra ? 7 : 4;
                    $sheetData .= '<c r="'.$cellRef.'" s="'.$style.'"/>';
                } elseif (is_int($val) || (is_numeric($val) && ! str_starts_with((string) $val, '0') && ! str_contains((string) $val, '-'))) {
                    // Nilai angka murni
                    $style = $isZebra ? 9 : 6;
                    $sheetData .= '<c r="'.$cellRef.'" s="'.$style.'"><v>'.$val.'</v></c>';
                } else {
                    // String / Nomor kontak diawali 0 / Kode
                    $str = (string) $val;
                    $isCenter = ($colIdx === 0)
                        || preg_match('/^\d{4}-\d{2}-\d{2}/', $str)
                        || preg_match('/^\d{2}:\d{2}/', $str)
                        || str_starts_with($str, 'VY-');

                    $style = $isCenter ? ($isZebra ? 8 : 5) : ($isZebra ? 7 : 4);
                    $escaped = htmlspecialchars($str, ENT_XML1, 'UTF-8');
                    $sheetData .= '<c r="'.$cellRef.'" s="'.$style.'" t="inlineStr"><is><t>'.$escaped.'</t></is></c>';
                }
            }
            $sheetData .= '</row>';
            $currentRow++;
            $dataIndex++;
        }

        // Render Summary Row jika disediakan
        if ($summary !== null && ! empty($summary)) {
            $sheetData .= '<row r="'.$currentRow.'" ht="26" customHeight="1">';
            foreach (array_values($summary) as $colIdx => $val) {
                $cellRef = self::colLetter($colIdx).$currentRow;
                if ($val === null || $val === '') {
                    $sheetData .= '<c r="'.$cellRef.'" s="10"/>';
                } elseif (is_int($val) || (is_numeric($val) && ! str_starts_with((string) $val, '0'))) {
                    $sheetData .= '<c r="'.$cellRef.'" s="12"><v>'.$val.'</v></c>';
                } else {
                    $escaped = htmlspecialchars((string) $val, ENT_XML1, 'UTF-8');
                    $sheetData .= '<c r="'.$cellRef.'" s="10" t="inlineStr"><is><t>'.$escaped.'</t></is></c>';
                }
            }
            $sheetData .= '</row>';
            $currentRow++;
        }

        $sheetData .= '</sheetData>';

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'.
            '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'.
            $colXml.
            $sheetData.
            '</worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();
    }

    /**
     * Mengubah indeks kolom 0-based menjadi huruf kolom Excel (0 => 'A', 25 => 'Z', 26 => 'AA').
     */
    public static function colLetter(int $colIndex): string
    {
        $letter = '';
        while ($colIndex >= 0) {
            $letter = chr($colIndex % 26 + 65).$letter;
            $colIndex = intdiv($colIndex, 26) - 1;
        }

        return $letter;
    }
}
