<?php
// app/Support/PhoneHelper.php
namespace App\Support;

class PhoneHelper
{
    public static function digitsOnly(?string $s): string {
        return preg_replace('/\D+/', '', (string) $s);
    }

    /** Normalisasi: +62… | 0… -> +62… | 62… -> +62… */
    public static function normalizeId(?string $s): string
    {
        $s = trim((string)$s);
        if ($s === '') return '';
        // buang spasi & dash
        $s = preg_replace('/[^\d\+]/', '', $s);

        if (str_starts_with($s, '+')) return $s;
        if (str_starts_with($s, '62')) return '+'.$s;
        if (str_starts_with($s, '0'))  return '+62'.substr($s,1);
        return '+'.$s; // fallback
    }

    /** Teks display, pertahankan '+' lalu blok digit: [3,3,4] -> 628 952 8634 501 */
    public static function displayPlus(string $num, array $blocks): string
    {
        $n = self::normalizeId($num);
        $hasPlus = str_starts_with($n, '+');
        $digits  = self::digitsOnly($n);
        $pos=0; $out=[];
        foreach ($blocks as $b){
            if ($pos >= strlen($digits)) break;
            $out[] = substr($digits, $pos, $b);
            $pos += $b;
        }
        if ($pos < strlen($digits)) $out[] = substr($digits, $pos);
        return ($hasPlus ? '+' : '') . implode(' ', $out);
    }

    /** tel: tanpa plus */
    public static function telHref(?string $s): string
    {
        if (!$s) return '#';
        return 'tel:'.ltrim(self::normalizeId($s), '+');
    }

    /** wa.me klasik (API WhatsApp) */
    public static function waHref(?string $s): string
    {
        if (!$s) return '#';
        return 'https://api.whatsapp.com/send?phone='.self::digitsOnly(self::normalizeId($s));
    }
}
