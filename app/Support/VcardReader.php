<?php

// app/Support/VcardReader.php
namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class VcardReader
{
    public static function findVcfFile(string $dir): ?string
    {
        if (!is_dir($dir)) return null;
        $files = collect(File::files($dir))
            ->filter(fn($f) => Str::endsWith(strtolower($f->getFilename()), '.vcf'))
            ->sortByDesc(fn($f) => $f->getMTime());
        return optional($files->first())->getPathname();
    }

    public static function load(string $dir): array
    {
        $vcf = self::findVcfFile($dir);
        if (!$vcf) return [];

        $raw = File::get($vcf);
        $raw = str_replace(["\r\n","\r"], "\n", $raw);

        $get = function(string $prefix) use($raw) {
            return preg_match("/^{$prefix}:(.*)$/mi", $raw, $m) ? trim($m[1]) : null;
        };

        // Multiple fields
        $getAll = function(array $prefixes) use($raw){
            $out=[];
            foreach ($prefixes as $p){
                if (preg_match_all("/^{$p}:(.*)$/mi", $raw, $ms)){
                    foreach ($ms[1] as $v){ $out[] = trim($v); }
                }
            }
            return array_values(array_filter($out));
        };

        // Photo base64 (optional)
        $photo = null;
        if (preg_match('/^PHOTO;.*?ENCODING=B:\s*(.+)$/ims', $raw, $pm)) {
            $b64 = preg_replace('/\s+/', '', $pm[1]);
            $photo = 'data:image/jpeg;base64,'.$b64; // langsung inline seperti file lama
        }

        return [
            'NAME'          => $get('FN'),
            'ORG'           => $get('ORG'),
            'TITLE'         => $get('TITLE'),
            'EMAIL'         => $get('EMAIL;TYPE=PREF,WORK') ?: $get('EMAIL'),
            'ADR'           => $get('ADR;TYPE=WORK;type=pref') ?: $get('ADR'),
            'MAPS_URL'      => $get('X-MAPS'),
            'URL'           => $get('URL'),
            'TEL_CELL'      => $get('TEL;TYPE=CELL,voice') ?: $get('TEL;TYPE=CELL'),
            'TELS_OFFICE'   => $getAll(['TEL;TYPE=WORK,voice','TEL;TYPE=WORK']),
            'TELS_HOTLINE'  => $getAll(['TEL;TYPE=HOTLINE,voice','TEL;TYPE=HOTLINE']),
            'PHOTO_SRC'     => $photo,
            '__vcf_path__'  => $vcf,
        ];
    }
}
