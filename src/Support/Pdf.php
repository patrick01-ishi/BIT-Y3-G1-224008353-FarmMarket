<?php
declare(strict_types=1);
namespace App\Support;

/** Tiny dependency-free single-page PDF writer (A4, built-in Helvetica fonts). Coordinates are in points, origin top-left. */
final class Pdf {
    public const W = 595.28, H = 841.89;
    private const REG = [278,278,355,556,556,889,667,191,333,333,389,584,278,333,278,278,556,556,556,556,556,556,556,556,556,556,278,278,584,584,584,556,1015,667,667,722,722,667,611,778,722,278,500,667,556,833,722,778,667,778,722,667,611,722,667,944,667,667,611,278,278,278,469,556,333,556,556,500,556,556,278,556,556,222,222,500,222,833,556,556,556,556,333,500,278,556,500,722,500,500,500,334,260,334,584];
    private const BLD = [278,333,474,556,556,889,722,238,333,333,389,584,278,333,278,278,556,556,556,556,556,556,556,556,556,556,333,333,584,584,584,611,975,722,722,722,722,667,611,778,722,278,556,722,611,833,722,778,667,778,722,667,611,722,667,944,667,667,611,333,278,333,584,556,333,556,611,556,611,556,333,611,611,278,278,556,278,889,611,611,611,611,389,556,333,611,556,778,556,556,500,389,280,389,584];
    private string $c = '';

    /** Colour as "#rrggbb" -> "r g b" in 0..1. */
    private static function rgb(string $hex): string {
        $hex = ltrim($hex, '#');
        return implode(' ', array_map(fn($i) => round(hexdec(substr($hex, $i, 2)) / 255, 3), [0, 2, 4]));
    }
    private static function y(float $y): float { return round(self::H - $y, 2); }
    private static function enc(string $s): string {
        $s = str_replace(["\u{2014}", "\u{2013}", "\u{00B7}", "\u{2019}", "\u{2018}"], ['-', '-', '-', "'", "'"], $s);
        $e = @mb_convert_encoding($s, 'Windows-1252', 'UTF-8');
        return $e === false ? preg_replace('/[^\x20-\x7E]/', '?', $s) : $e;
    }
    public function width(string $s, float $size, bool $bold = false): float {
        $t = $bold ? self::BLD : self::REG; $w = 0;
        foreach (str_split(self::enc($s)) as $ch) { $o = ord($ch); $w += ($o >= 32 && $o <= 126) ? $t[$o - 32] : 556; }
        return $w * $size / 1000;
    }
    /** Shorten text with an ellipsis so it fits in $max points. */
    public function fit(string $s, float $size, float $max, bool $bold = false): string {
        if ($this->width($s, $size, $bold) <= $max) return $s;
        while ($s !== '' && $this->width($s . '...', $size, $bold) > $max) $s = mb_substr($s, 0, -1);
        return rtrim($s) . '...';
    }
    public function rect(float $x, float $y, float $w, float $h, ?string $fill, ?string $stroke = null, float $lw = 1): void {
        $op = ($fill !== null ? 'f' : '') . ($stroke !== null ? 'S' : '');
        if ($fill !== null) $this->c .= self::rgb($fill) . " rg\n";
        if ($stroke !== null) $this->c .= self::rgb($stroke) . " RG $lw w\n";
        $op = $fill !== null && $stroke !== null ? 'B' : ($fill !== null ? 'f' : 'S');
        $this->c .= sprintf("%.2f %.2f %.2f %.2f re %s\n", $x, self::y($y + $h), $w, $h, $op);
    }
    public function line(float $x1, float $y1, float $x2, float $y2, string $color, float $lw = 1): void {
        $this->c .= self::rgb($color) . " RG $lw w\n" . sprintf("%.2f %.2f m %.2f %.2f l S\n", $x1, self::y($y1), $x2, self::y($y2));
    }
    /** Raw filled path from SVG-like commands: [['M',x,y],['L',x,y],['C',x1,y1,x2,y2,x,y],['Z']] scaled by $s at ($ox,$oy). */
    public function path(array $cmds, float $ox, float $oy, float $s, ?string $fill, ?string $stroke = null, float $lw = 1): void {
        $p = fn(float $x, float $y) => sprintf('%.2f %.2f', $ox + $x * $s, self::y($oy + $y * $s));
        $o = '';
        foreach ($cmds as $k) {
            $o .= match ($k[0]) {
                'M' => $p($k[1], $k[2]) . " m\n",
                'L' => $p($k[1], $k[2]) . " l\n",
                'C' => $p($k[1], $k[2]) . ' ' . $p($k[3], $k[4]) . ' ' . $p($k[5], $k[6]) . " c\n",
                default => "h\n",
            };
        }
        if ($fill !== null) $this->c .= self::rgb($fill) . " rg\n";
        if ($stroke !== null) $this->c .= self::rgb($stroke) . " RG " . ($lw * $s) . " w 1 J\n";
        $this->c .= $o . ($fill !== null && $stroke !== null ? 'B' : ($fill !== null ? 'f' : 'S')) . "\n";
    }
    /** $align: 'l', 'r' or 'c' relative to $x. $y is the text baseline. */
    public function text(float $x, float $y, string $s, float $size, string $color = '#000000', bool $bold = false, string $align = 'l', float $spacing = 0): void {
        $w = $this->width($s, $size, $bold) + $spacing * max(0, mb_strlen($s) - 1);
        if ($align === 'r') $x -= $w; elseif ($align === 'c') $x -= $w / 2;
        $e = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], self::enc($s));
        $this->c .= sprintf("BT /%s %.2f Tf %s rg %.2f Tc %.2f %.2f Td (%s) Tj ET\n", $bold ? 'F2' : 'F1', $size, self::rgb($color), $spacing, $x, self::y($y), $e);
    }
    public function output(string $title): string {
        $objs = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            sprintf('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> /Contents 4 0 R >>', self::W, self::H),
            "<< /Length " . strlen($this->c) . " >>\nstream\n" . $this->c . "endstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            '<< /Title (' . str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], self::enc($title)) . ') /Producer (FarmMarket) >>',
        ];
        $out = "%PDF-1.4\n"; $off = [];
        foreach ($objs as $i => $o) { $off[$i] = strlen($out); $out .= ($i + 1) . " 0 obj\n$o\nendobj\n"; }
        $x = strlen($out);
        $out .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
        foreach ($off as $o) $out .= sprintf("%010d 00000 n \n", $o);
        return $out . "trailer\n<< /Size " . (count($objs) + 1) . " /Root 1 0 R /Info 7 0 R >>\nstartxref\n$x\n%%EOF";
    }
}
