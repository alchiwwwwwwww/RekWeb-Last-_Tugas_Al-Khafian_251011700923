<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Di Balik Lensa', 'Perlengkapan kamera siap menemani ide baru.', 'images/gallery-studio.svg'],
            ['Berburu Cahaya Pagi', 'Mencari cahaya lembut untuk foto lanskap.', 'images/gallery-sunrise.svg'],
            ['Ruang Kreator', 'Set sederhana untuk membuat foto dan video produk.', 'images/gallery-creator.svg'],
            ['Cerita di Jalan', 'Momen sehari-hari yang tertangkap di tengah kota.', 'images/gallery-street.svg'],
            ['Detail Kecil', 'Lensa makro membantu memperlihatkan tekstur dan detail.', 'images/gallery-macro.svg'],
            ['Kenangan Instan', 'Cetakan kecil untuk dibawa pulang dan dibagikan.', 'images/gallery-instant.svg'],
            ['Belajar Fotografi', 'Latihan bersama membuat proses belajar lebih seru.', 'images/gallery-class.svg'],
            ['Jelajah Alam', 'Kamera dan lensa menemani perjalanan di alam terbuka.', 'images/gallery-nature.svg'],
        ];

        foreach ($items as [$title, $caption, $image]) {
            Gallery::firstOrCreate(['title' => $title], ['caption' => $caption, 'image' => $image]);
        }
    }
}
