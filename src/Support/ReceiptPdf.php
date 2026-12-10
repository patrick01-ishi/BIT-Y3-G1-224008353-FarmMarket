<?php
declare(strict_types=1);
namespace App\Support;

/** Builds the downloadable proof-of-payment PDF: receipt details only, no website chrome. */
final class ReceiptPdf {
    private const INK = '#1f3d2b', GREEN = '#2e8b57', DARK = '#1f6b43', MUTED = '#667788', LINE = '#dde6d9', BAND = '#f1f7f2', RED = '#c0392b';

    public static function render(array $pay): string {
        $refunded = $pay['status'] === 'Refunded';
        $accent = $refunded ? self::RED : self::GREEN;
        $L = 48.0; $R = Pdf::W - 48; $CW = $R - $L;
        $pdf = new Pdf();
        $amount = (float)$pay['amount'];
        $qty = (float)$pay['quantity_kg'];
        $unit = $qty > 0 ? $amount / $qty : 0;
        $phone = (string)($pay['payer_phone'] ?? '');
        $masked = $phone === '' ? '' : mb_substr($phone, 0, 3) . str_repeat('*', max(0, mb_strlen($phone) - 5)) . mb_substr($phone, -2);
        $money = fn(float $v, int $d = 0) => number_format($v, $d);

        // frame + top accent bar
        $pdf->rect($L - 14, 36, $CW + 28, 470, '#ffffff', self::LINE, 1);
        $pdf->rect($L - 14, 36, $CW + 28, 8, $accent);

        // logo (same artwork as assets/img/logo.svg)
        $ox = $L; $oy = 66; $s = 52 / 64;
        $pdf->path([['M',16,0],['L',48,0],['C',56,0,64,8,64,16],['L',64,48],['C',64,56,56,64,48,64],['L',16,64],['C',8,64,0,56,0,48],['L',0,16],['C',0,8,8,0,16,0],['Z']], $ox, $oy, $s, self::DARK);
        $pdf->path([['M',50,19],['C',50,22.3,47.3,25,44,25],['C',40.7,25,38,22.3,38,19],['C',38,15.7,40.7,13,44,13],['C',47.3,13,50,15.7,50,19],['Z']], $ox, $oy, $s, '#f2c94c');
        $pdf->path([['M',32,50],['L',32,30]], $ox, $oy, $s, null, '#ffffff', 3.2);
        $pdf->path([['M',32,34],['C',23,35,18,30,18,23],['C',26,22,32,26,32,34],['Z']], $ox, $oy, $s, '#ffffff');
        $pdf->path([['M',32,40],['C',40,40,45,36,45,30],['C',37,29,32,33,32,40],['Z']], $ox, $oy, $s, '#d9f2e1');
        $pdf->path([['M',16,46],['L',48,46],['L',45,56],['L',19,56],['Z']], $ox, $oy, $s, '#14472d');

        $pdf->text($L + 66, 90, 'FarmMarket', 20, self::INK, true);
        $pdf->text($L + 66, 105, 'Online Farm Produce Marketplace', 9, self::MUTED);
        $pdf->text($L + 66, 117, 'Rwanda - farm-to-table trading platform', 9, self::MUTED);

        $pdf->text($R, 80, 'OFFICIAL DOCUMENT', 8, self::MUTED, true, 'r', 1.2);
        $pdf->text($R, 102, 'Proof of Payment', 20, self::INK, true, 'r');
        $label = $refunded ? 'REFUNDED' : 'PAID';
        $bw = $pdf->width($label, 10, true) + 2.4 * 7 + 24;
        $pdf->rect($R - $bw, 112, $bw, 20, $refunded ? '#fdecea' : '#e3f4e8', $accent, 1.2);
        $pdf->text($R - $bw / 2, 126, $label, 10, $accent, true, 'c', 2.4);
        $pdf->line($L, 146, $R, 146, self::INK, 1.5);

        // reference band
        $pdf->rect($L - 14, 147, $CW + 28, 46, self::BAND);
        $cols = [['RECEIPT NO.', (string)$pay['reference']], ['DATE PAID', (string)$pay['paid_at']], ['ORDER', '#' . (int)$pay['order_id']]];
        $cx = [$L, $L + 200, $L + 380];
        foreach ($cols as $i => [$k, $v]) {
            $pdf->text($cx[$i], 163, $k, 7.5, self::MUTED, true, 'l', 1);
            $pdf->text($cx[$i], 180, $pdf->fit($v, 11, ($i === 0 ? 190 : 170), true), 11, self::INK, true);
        }
        $pdf->line($L - 14, 193, $R + 14, 193, self::LINE, 1);

        // parties
        $y0 = 222; $pw = ($CW - 20) / 3;
        $parties = [
            ['PAID BY (BUYER)', (string)$pay['buyer_name'], (string)$pay['buyer_email']],
            ['PAID TO (FARMER)', (string)$pay['farmer_name'], ''],
            ['PAYMENT METHOD', (string)$pay['method'], $masked],
        ];
        foreach ($parties as $i => [$h, $a, $b]) {
            $x = $L + $i * ($pw + 10);
            $pdf->text($x, $y0, $h, 7.5, self::DARK, true, 'l', 1);
            $pdf->text($x, $y0 + 16, $pdf->fit($a, 11, $pw - 6, true), 11, self::INK, true);
            if ($b !== '') $pdf->text($x, $y0 + 30, $pdf->fit($b, 9.5, $pw - 6), 9.5, self::MUTED);
        }

        // items table
        $ty = 280; $rh = 26;
        $pdf->rect($L, $ty, $CW, $rh, self::INK);
        $c = ['item' => $L + 10, 'qty' => $L + 300, 'unit' => $L + 405, 'amt' => $R - 10];
        $pdf->text($c['item'], $ty + 17, 'ITEM', 8, '#ffffff', true, 'l', .8);
        $pdf->text($c['qty'], $ty + 17, 'QTY (KG)', 8, '#ffffff', true, 'r', .8);
        $pdf->text($c['unit'], $ty + 17, 'PRICE/KG (RWF)', 8, '#ffffff', true, 'r', .8);
        $pdf->text($c['amt'], $ty + 17, 'AMOUNT (RWF)', 8, '#ffffff', true, 'r', .8);
        $ry = $ty + $rh;
        $pdf->rect($L, $ry, $CW, 32, null, self::LINE, .8);
        $pdf->text($c['item'], $ry + 20, $pdf->fit((string)$pay['produce_name'], 11, 270), 11, self::INK);
        $pdf->text($c['qty'], $ry + 20, rtrim(rtrim(number_format($qty, 2), '0'), '.'), 11, self::INK, false, 'r');
        $pdf->text($c['unit'], $ry + 20, $money($unit, 2), 11, self::INK, false, 'r');
        $pdf->text($c['amt'], $ry + 20, $money($amount), 11, self::INK, false, 'r');
        $fy = $ry + 32;
        $pdf->rect($L, $fy, $CW, 34, $refunded ? '#fdecea' : '#e3f4e8', self::LINE, .8);
        $pdf->text($L + 10, $fy + 22, 'Total ' . ($refunded ? 'refunded' : 'paid'), 12, self::INK, true);
        $pdf->text($c['amt'], $fy + 22, $money($amount) . ' RWF', 13, $accent, true, 'r');

        // notes
        $ny = $fy + 66;
        $pdf->text($L, $ny, 'Order status:', 10, self::INK, true);
        $pdf->text($L + $pdf->width('Order status: ', 10, true), $ny, (string)$pay['order_status'], 10, self::INK);
        $note = ['Thank you for buying directly from our farmers. This payment was simulated for demonstration;',
                 'no real money was moved. This receipt is generated by FarmMarket and is valid without a signature.'];
        foreach ($note as $i => $t) $pdf->text($L, $ny + 22 + $i * 13, $t, 8.5, self::MUTED);

        // footer inside frame
        $pdf->line($L, 486, $R, 486, self::LINE, 1);
        $pdf->text(Pdf::W / 2, 500, 'FarmMarket - Receipt ' . $pay['reference'], 8, self::MUTED, false, 'c');

        return $pdf->output('Receipt ' . $pay['reference']);
    }
}
