<?php

// app/Http/Controllers/VcardController.php
namespace App\Http\Controllers;

use App\Models\Vcard;

class VcardController extends Controller
{
    public function show(string $slug)
    {
        // ambil dari database
        $v = Vcard::where('slug', $slug)->where('active', true)->firstOrFail();

        // siapkan variabel untuk view
        $nama   = $v->full_name;
        $pt     = $v->org;
        $title  = $v->title;
        $email  = $v->email;
        $alamat = $v->address;
        $maps_url = $v->maps_url;
        $web    = $v->website_url;
        $gambar = $v->photo_path
            ? asset('storage/'.$v->photo_path)
            : asset('vcard-assets/img/default-avatar.png');

        // format nomor
        $mobile_disp = $v->tel_cell;
        $mobile_href = $v->tel_cell ? 'tel:'.preg_replace('/\D+/', '', $v->tel_cell) : '#';
        $office_items = $v->tel_work ? [['disp'=>$v->tel_work, 'href'=>'tel:'.preg_replace('/\D+/','',$v->tel_work)]] : [];
        $hotline_items = $v->tel_hotline ? [['disp'=>$v->tel_hotline, 'href'=>'https://api.whatsapp.com/send?phone='.preg_replace('/\D+/','',$v->tel_hotline)]] : [];

        $vcf_download = route('vcard.download', $slug);

        return view('vcard.show', compact(
            'slug','nama','pt','title','email','alamat','maps_url','web','gambar',
            'mobile_disp','mobile_href','office_items','hotline_items','vcf_download'
        ));
    }

    public function download(string $slug)
    {
        $v = Vcard::where('slug', $slug)->firstOrFail();

        $vcf = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'FN:'.$v->full_name,
            'ORG:'.$v->org,
            'TITLE:'.$v->title,
            'EMAIL;TYPE=PREF,WORK:'.$v->email,
            'TEL;TYPE=CELL,voice:'.$v->tel_cell,
            'TEL;TYPE=WORK,voice:'.$v->tel_work,
            'TEL;TYPE=HOTLINE,voice:'.$v->tel_hotline,
            'ADR;TYPE=WORK:;;'.str_replace("\n",' ',$v->address),
            'URL:'.$v->website_url,
            'END:VCARD'
        ];

        $content = implode("\r\n", array_filter($vcf))."\r\n";
        $filename = $v->slug.'.vcf';

        return response($content, 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
