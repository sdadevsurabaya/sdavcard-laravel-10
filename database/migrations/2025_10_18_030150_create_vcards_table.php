<?php

// database/migrations/2025_10_18_000000_create_vcards_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vcards', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();             // "aguss", "arfra", dst (nama folder)
            $t->string('first_name')->nullable();
            $t->string('last_name')->nullable();
            $t->string('full_name');                  // FN di vcf :contentReference[oaicite:2]{index=2}
            $t->string('org')->nullable();            // ORG :contentReference[oaicite:3]{index=3}
            $t->string('title')->nullable();          // TITLE :contentReference[oaicite:4]{index=4}
            $t->string('email')->nullable();          // EMAIL :contentReference[oaicite:5]{index=5}
            $t->string('tel_cell')->nullable();       // TEL;TYPE=CELL :contentReference[oaicite:6]{index=6}
            $t->string('tel_work')->nullable();       // TEL;TYPE=WORK :contentReference[oaicite:7]{index=7}
            $t->string('tel_hotline')->nullable();    // TEL;TYPE=HOTLINE :contentReference[oaicite:8]{index=8}:contentReference[oaicite:9]{index=9}
            $t->text('address')->nullable();          // ADR :contentReference[oaicite:10]{index=10}
            $t->string('maps_url')->nullable();       // X-MAPS :contentReference[oaicite:11]{index=11}:contentReference[oaicite:12]{index=12}
            $t->string('website_url')->nullable();    // URL :contentReference[oaicite:13]{index=13}
            $t->string('photo_path')->nullable();     // disimpan di storage
            $t->json('meta')->nullable();             // fleksibel (theme, socials, dsb)
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('vcards'); }
};

