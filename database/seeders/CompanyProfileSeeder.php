<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::firstOrCreate(['name' => 'Halo Cam'], ['tagline' => 'Temukan kamera yang tepat untuk setiap cerita.', 'about' => 'Halo Cam adalah toko kamera dan perlengkapan fotografi yang membantu kreator menemukan perangkat sesuai kebutuhan dan anggaran. Kami percaya setiap cerita layak diabadikan dengan cara terbaik.', 'address' => 'Alamat toko dapat diubah melalui dashboard admin', 'phone' => '081912820792', 'email' => 'alKhafiann@gmail.com', 'instagram' => '@halocam']);
        CompanyProfile::query()->where('name', 'Halo Cam')->update(['phone' => '081912820792', 'email' => 'alKhafiann@gmail.com']);
    }
}
