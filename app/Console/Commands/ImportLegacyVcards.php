<?php
// app/Console/Commands/ImportLegacyVcards.php
namespace App\Console\Commands;

use App\Models\Vcard;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportLegacyVcards extends Command
{
    protected $signature = 'vcards:import-legacy {path=public/v}';
    protected $description = 'Import vCards from legacy folders (public/v/{slug}) into database';

    public function handle(): int
    {
        $base = base_path($this->argument('path'));
        if (!is_dir($base)) {
            $this->error("Path not found: $base");
            return self::FAILURE;
        }

        foreach (File::directories($base) as $dir) {
            $slug = basename($dir);

            // Ambil file .vcf pertama
            $vcfPath = collect(File::files($dir))->first(fn($f) => Str::endsWith(strtolower($f->getFilename()), '.vcf'));
            if (!$vcfPath) { $this->warn("No .vcf for {$slug}"); continue; }

            $raw = File::get($vcfPath->getPathname());
            // Normalisasi CRLF
            $raw = str_replace(["\r\n","\r"], "\n", $raw);

            $get = function(string $prefix) use($raw) {
                if (preg_match("/^{$prefix}:(.*)$/mi", $raw, $m)) return trim($m[1]);
                return null;
            };

            $data = [
                'slug'         => $slug,
                'full_name'    => $get('FN') ?: Str::headline($slug),
                'org'          => $get('ORG'),
                'title'        => $get('TITLE'),
                'email'        => $get('EMAIL;TYPE=PREF,WORK') ?: $get('EMAIL'),
                'tel_cell'     => $get('TEL;TYPE=CELL,voice') ?: $get('TEL;TYPE=CELL'),
                'tel_work'     => $get('TEL;TYPE=WORK,voice') ?: $get('TEL;TYPE=WORK'),
                'tel_hotline'  => $get('TEL;TYPE=HOTLINE,voice') ?: $get('TEL;TYPE=HOTLINE'),
                'address'      => $get('ADR;TYPE=WORK;type=pref') ?: $get('ADR'),
                'maps_url'     => $get('X-MAPS'),
                'website_url'  => preg_replace('/^https?:\/\//','', (string) $get('URL')),
            ];

            // Nama depan/belakang dari N:Last;First;;;
            if ($n = $get('N')) {
                $parts = explode(';', $n);
                $data['last_name']  = $parts[0] ?? null;
                $data['first_name'] = $parts[1] ?? null;
            }

            // Foto dari PHOTO;...;ENCODING=B: <base64>
            $photoPath = null;
            if (preg_match('/^PHOTO;.*?ENCODING=B:\s*(.+)$/ims', $raw, $pm)) {
                $b64 = preg_replace('/\s+/', '', $pm[1]); // hapus newline di base64
                $bin = base64_decode($b64, true);
                if ($bin) {
                    $ext = 'jpg'; // tipe umum dari contoh :contentReference[oaicite:14]{index=14}:contentReference[oaicite:15]{index=15}
                    $store = "vcards/{$slug}/photo.{$ext}";
                    Storage::disk('public')->put($store, $bin);
                    $photoPath = $store;
                }
            }
            if ($photoPath) $data['photo_path'] = $photoPath;

            // Upsert
            Vcard::updateOrCreate(['slug'=>$slug], $data);
            $this->info("Imported: {$slug}");
        }

        $this->info('Done.');
        return self::SUCCESS;
    }
}
