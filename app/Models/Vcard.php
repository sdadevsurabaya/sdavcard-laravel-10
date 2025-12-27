<?php

// app/Models/Vcard.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vcard extends Model
{
    protected $fillable = [
        'slug','first_name','last_name','full_name','org','title','email',
        'tel_cell','tel_work','tel_hotline','address','maps_url','website_url',
        'photo_path','meta','active'
    ];
    protected $casts = ['meta' => 'array', 'active' => 'boolean'];
}
