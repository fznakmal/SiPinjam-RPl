<?php
declare(strict_types=1);
namespace App\Core;

/** Generator PDF 1.4 sederhana, landscape A4; tanpa dependency tambahan. */
final class PdfWriter
{
    private static function safe(string $text): string
    {
        $table = ['–'=>'-', '—'=>'-', '’'=>"'", '“'=>'"', '”'=>'"', '•'=>'-', '…'=>'...'];
        $text = strtr($text, $table);
        $text = preg_replace('/[^\x20-\x7E]/', '?', $text) ?? '';
        return str_replace(['\\','(',')'], ['\\\\','\\(','\\)'], $text);
    }

    private static function line(string $text, int $x, int $y, int $size = 9, bool $bold = false): string
    {
        return sprintf("BT /F%d %d Tf 1 0 0 1 %d %d Tm (%s) Tj ET\n", $bold ? 2 : 1, $size, $x, $y, self::safe($text));
    }

    public static function output(string $filename, array $headers, array $rows, string $period): never
    {
        $pages = []; $batch = array_chunk($rows, 30);
        if (!$batch) $batch = [[]];
        $colWidths = [95,95,130,100,95,90,52,65,65];
        foreach ($batch as $pageNum => $pageRows) {
            $commands = "0.12 0.22 0.46 rg 0 534 842 62 re f\n1 1 1 rg\n";
            $commands .= self::line('SI-PINJAM  /  UNIVERSITAS INDRAPRASTA PGRI', 32, 566, 17, true);
            $commands .= self::line('LAPORAN PEMINJAMAN FASILITAS', 32, 548, 10);
            $commands .= "0 0 0 rg\n" . self::line('Periode: ' . $period, 32, 513, 10);
            $commands .= self::line('Dicetak: ' . date('d-m-Y H:i') . ' WIB', 610, 513, 9);
            $x = 32;
            $commands .= "0.90 0.94 0.99 rg 30 481 782 21 re f\n0.08 0.16 0.30 rg\n";
            foreach ($headers as $i => $h) {
                $commands .= self::line(substr((string) $h, 0, 21), $x + 4, 487, 8, true);
                $x += $colWidths[$i] ?? 60;
            }
            foreach ($pageRows as $ri => $row) {
                $y = 464 - $ri * 14;
                if ($ri % 2) $commands .= sprintf("0.97 0.98 1 rg 30 %d 782 14 re f\n", $y - 4);
                $commands .= "0.12 0.17 0.28 rg\n";
                $x = 32;
                foreach (array_values($row) as $ci => $cell) {
                    $limit = max(6, (int) floor(($colWidths[$ci] ?? 60) / 5.6));
                    $short = strlen((string) $cell) > $limit ? substr((string) $cell, 0, $limit - 2) . '..' : (string) $cell;
                    $commands .= self::line($short, $x + 4, $y, 8);
                    $x += $colWidths[$ci] ?? 60;
                }
            }
            $commands .= self::line('Halaman ' . ($pageNum + 1) . ' dari ' . count($batch) . '   |   Total ' . count($rows) . ' transaksi', 580, 24, 9);
            $pages[] = $commands;
        }
        $objects = [1 => '<< /Type /Catalog /Pages 2 0 R >>'];
        $n = count($pages);
        $kids = [];
        for ($i = 0; $i < $n; $i++) $kids[] = (4 + $i * 2) . ' 0 R';
        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $n . ' >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        for ($i = 0; $i < $n; $i++) {
            $pageId = 4 + $i * 2; $contentId = $pageId + 1;
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 3 0 R /F2 " . (4 + $n * 2) . " 0 R >> >> /Contents {$contentId} 0 R >>";
            $objects[$contentId] = '<< /Length ' . strlen($pages[$i]) . " >>\nstream\n" . $pages[$i] . "endstream";
        }
        $objects[4 + $n * 2] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';
        ksort($objects);
        $pdf = "%PDF-1.4\n"; $positions = [0 => 0];
        foreach ($objects as $id => $object) {
            $positions[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $object . "\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (max(array_keys($objects)) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= max(array_keys($objects)); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $positions[$i] ?? 0);
        }
        $pdf .= "trailer\n<< /Size " . (max(array_keys($objects)) + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: no-store');
        echo $pdf; exit;
    }
}
