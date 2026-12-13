<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Seed only the master facilities table safely using updateOrCreate.
     */
    public function run(): void
    {
        $facilities = [
            // 4 Fasilitas Unggulan yang tampil di halaman depan (Landing Page)
            [
                'name' => 'Akses 24 Jam',
                'category' => 'Umum',
                'description' => 'Gerbang kartu & CCTV aktif sepanjang hari',
                'is_active' => true,
                'show_on_landing' => true,
            ],
            [
                'name' => 'WiFi Tiap Lantai',
                'category' => 'Elektronik',
                'description' => 'Koneksi fiber stabil untuk kerja & kuliah',
                'is_active' => true,
                'show_on_landing' => true,
            ],
            [
                'name' => 'Perbaikan Cepat',
                'category' => 'Umum',
                'description' => 'Lapor kendala kamar langsung dari akun',
                'is_active' => true,
                'show_on_landing' => true,
            ],
            [
                'name' => 'Parkir Mobil/Motor',
                'category' => 'Area Bersama',
                'description' => 'Area parkir luas dan terpantau untuk kendaraan penghuni',
                'is_active' => true,
                'show_on_landing' => true,
            ],

            // Master Fasilitas Kamar & Area Bersama lainnya
            [
                'name' => 'AC',
                'category' => 'Elektronik',
                'description' => 'Pendingin ruangan rutin diservis agar tetap sejuk',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'AC Inverter',
                'category' => 'Elektronik',
                'description' => 'Pendingin ruangan hemat daya dengan suhu stabil',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'WiFi Cepat',
                'category' => 'Elektronik',
                'description' => 'Akses internet harian cepat di dalam kamar',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'WiFi 100Mbps',
                'category' => 'Elektronik',
                'description' => 'Jaringan fiber berkecepatan tinggi untuk kerja jarak jauh',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Smart TV 32"',
                'category' => 'Elektronik',
                'description' => 'Televisi pintar siap terhubung ke layanan streaming',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Kulkas Mini',
                'category' => 'Elektronik',
                'description' => 'Pendingin pribadi di kamar untuk makanan dan minuman',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Water Heater',
                'category' => 'Kamar Mandi',
                'description' => 'Pemanas air otomatis untuk mandi lebih nyaman',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Kamar Mandi Dalam',
                'category' => 'Kamar Mandi',
                'description' => 'Kamar mandi pribadi bersih dengan shower dan kloset duduk',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Kamar Mandi Luar Bersih',
                'category' => 'Kamar Mandi',
                'description' => 'Kamar mandi bersama yang dibersihkan secara berkala',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Kasur Springbed',
                'category' => 'Furnitur',
                'description' => 'Kasur pegas empuk lengkap dengan sprei dan bantal',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Kasur Queen Size',
                'category' => 'Furnitur',
                'description' => 'Tempat tidur ukuran queen yang lega dan nyaman',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Kasur King Size',
                'category' => 'Furnitur',
                'description' => 'Tempat tidur ekstra luas untuk kenyamanan maksimal',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Lemari Pakaian',
                'category' => 'Furnitur',
                'description' => 'Lemari dua pintu dengan ruang gantung dan rak lipat',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Lemari Cermin',
                'category' => 'Furnitur',
                'description' => 'Lemari pakaian dilengkapi cermin tinggi di pintu',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Meja & Kursi Kerja',
                'category' => 'Furnitur',
                'description' => 'Area belajar dan bekerja ergonomis dengan stopkontak dekat',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Sofa Santai',
                'category' => 'Furnitur',
                'description' => 'Area duduk nyaman untuk bersantai di dalam kamar',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Balkon Pribadi',
                'category' => 'Umum',
                'description' => 'Area terbuka pribadi dengan sirkulasi udara alami',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Jendela Luar',
                'category' => 'Umum',
                'description' => 'Pencahayaan matahari alami dan ventilasi udara segar',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Dapur Bersama',
                'category' => 'Area Bersama',
                'description' => 'Kompor, wastafel, dan area masak bersih untuk penghuni',
                'is_active' => true,
                'show_on_landing' => false,
            ],
            [
                'name' => 'Cleaning Service Berkala',
                'category' => 'Umum',
                'description' => 'Pembersihan rutin area bersama dan perawatan kebersihan',
                'is_active' => true,
                'show_on_landing' => false,
            ],
        ];

        foreach ($facilities as $item) {
            Facility::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category' => $item['category'],
                    'description' => $item['description'],
                    'is_active' => $item['is_active'],
                    'show_on_landing' => $item['show_on_landing'],
                ]
            );
        }
    }
}
