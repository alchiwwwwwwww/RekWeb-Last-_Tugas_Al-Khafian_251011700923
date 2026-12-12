<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Canon EOS R50', 'Canon', 'Mirrorless', 12499000, 8, '24.2 MP', 'APS-C CMOS', 'RF-S 18-45mm', '4K 30p', 'Wi-Fi, Bluetooth', 'Mirrorless ringan untuk kreator pemula, dengan autofocus cerdas dan layar sentuh vari-angle.'],
            ['Sony Alpha a6400', 'Sony', 'Mirrorless', 13999000, 6, '24.2 MP', 'APS-C Exmor CMOS', 'E PZ 16-50mm', '4K 30p', 'Wi-Fi, NFC', 'Autofokus cepat dan pelacakan subjek untuk foto maupun video harian.'],
            ['Fujifilm X-S20', 'Fujifilm', 'Mirrorless', 23999000, 4, '26.1 MP', 'APS-C X-Trans CMOS 4', 'XF 15-45mm', '6.2K 30p', 'Wi-Fi, Bluetooth', 'Kamera hybrid dengan stabilisasi dalam bodi dan profil warna khas Fujifilm.'],
            ['Nikon Z fc', 'Nikon', 'Mirrorless', 15499000, 5, '20.9 MP', 'APS-C CMOS', 'NIKKOR Z DX 16-50mm', '4K 30p', 'Wi-Fi, Bluetooth', 'Desain klasik dengan kontrol manual intuitif dan koneksi ponsel SnapBridge.'],
            ['Canon EOS R6 Mark II', 'Canon', 'Full-frame', 38999000, 3, '24.2 MP', 'Full-frame CMOS', 'RF 24-105mm', '4K 60p', 'Wi-Fi, Bluetooth', 'Kamera full-frame serbaguna untuk aksi, acara, dan produksi video profesional.'],
            ['Sony ZV-E10 II', 'Sony', 'Kamera vlog', 16999000, 7, '26 MP', 'APS-C Exmor R CMOS', 'E PZ 16-50mm', '4K 60p', 'Wi-Fi, Bluetooth, USB-C', 'Kamera vlog dengan mikrofon terarah, mode presentasi produk, dan streaming USB.'],
            ['Canon EOS 90D', 'Canon', 'DSLR', 21999000, 3, '32.5 MP', 'APS-C CMOS', 'EF-S 18-135mm', '4K 30p', 'Wi-Fi, Bluetooth', 'DSLR untuk fotografer yang menyukai jendela bidik optik dan kendali fisik. Sensor 32.5 MP memberi ruang untuk memotong gambar, sementara autofocus Dual Pixel membantu saat memakai layar Live View. Cocok untuk kegiatan, olahraga, dan belajar fotografi manual.'],
            ['Sony ZV-1 II', 'Sony', 'Compact vlog', 12999000, 5, '20.1 MP', '1.0-type Exmor RS CMOS', '18-50mm ekuivalen, f/1.8-4.0', '4K 30p', 'Wi-Fi, USB-C', 'Kamera saku dengan lensa zoom lebar yang menyatu dengan bodi, jadi praktis untuk dibawa tanpa berganti lensa. Mikrofon tiga kapsul terarah, layar vari-angle, dan mode Product Showcase membantu vlog serta video ulasan.'],
            ['GoPro HERO13 Black', 'GoPro', 'Action camera', 6999000, 6, '27.6 MP aktif', '1/1.9-inch CMOS', '12-39mm ekuivalen', '5.3K 60p', 'Wi-Fi 6, Bluetooth, USB-C', 'Kamera aksi ringkas untuk bersepeda, perjalanan, dan kegiatan luar ruang. Stabilization HyperSmooth 6.0, bodi tahan air hingga 10 meter, serta pilihan rasio video yang lebar membuatnya fleksibel untuk potongan vertikal maupun horizontal.'],
            ['Fujifilm instax mini 12', 'Fujifilm', 'Kamera instant', 1199000, 10, 'Cetak foto 62 × 46 mm', 'Film instant analog', '60mm f/12.7', 'Tidak tersedia (foto instant)', 'Tidak tersedia', 'Kamera instan yang mencetak foto langsung ke film instax mini. Pengoperasiannya sederhana dengan exposure otomatis dan mode close-up, cocok untuk acara, hadiah, dan menyimpan kenangan fisik. Film dijual terpisah.'],
            ['Panasonic LUMIX FZ80D', 'Panasonic', 'Bridge camera', 6499000, 4, '18.1 MP', '1/2.3-inch MOS', '20-1200mm ekuivalen, optical zoom 60×', '4K 30p', 'USB, HDMI', 'Kamera bridge dengan lensa superzoom terintegrasi. Rentang 20-1200mm ekuivalen membantu memotret lanskap lebar hingga subjek jauh tanpa membawa beberapa lensa; stabilisasi optik membantu saat menggunakan zoom panjang.'],
            ['Nikon D850', 'Nikon', 'DSLR full-frame', 47999000, 2, '45.7 MP', 'FX BSI CMOS full-frame', 'AF-S 24-120mm f/4G VR', '4K UHD 30p', 'Wi-Fi, Bluetooth', 'DSLR resolusi tinggi untuk lanskap, potret, dan pekerjaan studio. Sensor FX 45.7 MP memberi detail besar, jendela bidik optik membantu komposisi, dan bodi kokoh mendukung pemotretan panjang. Lensa kit 24-120mm mencakup sudut lebar hingga tele pendek.'],
            ['Canon PowerShot G7 X Mark III', 'Canon', 'Compact', 10499000, 4, '20.1 MP', '1.0-inch stacked CMOS', '24-100mm ekuivalen, f/1.8-2.8', '4K 30p', 'Wi-Fi, Bluetooth, USB-C', 'Kamera saku premium dengan lensa zoom cerah yang menyatu dengan bodi. Ringkas untuk perjalanan, foto keluarga, dan vlog ringan tanpa membawa kamera berlensa tukar. Layar dapat dimiringkan untuk selfie dan video.'],
            ['Blackmagic Pocket Cinema Camera 6K G2', 'Blackmagic Design', 'Cinema camera', 39999000, 2, '6K hingga 6144 × 3456', 'Super 35 HDR', 'EF mount, lensa dapat diganti', '6K 50p; 4K 60p', 'USB-C, HDMI', 'Kamera produksi video dengan kontrol gambar dan format rekaman untuk proses penyuntingan profesional. Sensor Super 35, mount EF aktif, layar sentuh 5 inci, dan perekaman ke SSD USB-C mendukung rig produksi yang fleksibel.'],
            ['Hasselblad X2D 100C', 'Hasselblad', 'Medium format', 129999000, 1, '100 MP', '43.8 × 32.9 mm BSI CMOS', 'XCD 55mm f/2.5 V', 'Tidak tersedia (kamera foto)', 'USB-C, Wi-Fi', 'Kamera medium format untuk kebutuhan detail dan tonal tingkat tinggi, seperti potret studio, produk, dan lanskap. Sensor 100 MP, warna 16-bit, stabilisasi 5-axis, dan SSD internal 1 TB ditujukan untuk alur kerja fotografi profesional.'],
        ];
        foreach ($items as [$name,$brand,$category,$price,$stock,$resolution,$sensor,$lens,$video,$connectivity,$description]) {
            Product::firstOrCreate(['name' => $name], compact('brand', 'category', 'price', 'stock', 'resolution', 'sensor', 'lens', 'video', 'connectivity', 'description') + ['featured' => true]);
        }
    }
}
