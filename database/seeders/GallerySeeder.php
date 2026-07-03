<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $dummy = [
            ['title' => 'Kegiatan Kerja Bakti', 'category' => 'Kegiatan', 'image' => 'https://picsum.photos/seed/gallery1/800/600'],
            ['title' => 'Rapat Warga Bulanan', 'category' => 'Rapat', 'image' => 'https://picsum.photos/seed/gallery2/800/600'],
            ['title' => 'Peringatan HUT RI Ke-79', 'category' => 'Acara', 'image' => 'https://picsum.photos/seed/gallery3/800/600'],
            ['title' => 'Lomba 17 Agustus', 'category' => 'Acara', 'image' => 'https://picsum.photos/seed/gallery4/800/600'],
            ['title' => 'Pengajian Rutin', 'category' => 'Keagamaan', 'image' => 'https://picsum.photos/seed/gallery5/800/600'],
            ['title' => 'Posyandu Balita', 'category' => 'Kesehatan', 'image' => 'https://picsum.photos/seed/gallery6/800/600'],
            ['title' => 'Kerja Bakti Mingguan', 'category' => 'Kegiatan', 'image' => 'https://picsum.photos/seed/gallery7/800/600'],
            ['title' => 'Sosialisasi Keamanan Lingkungan', 'category' => 'Sosialisasi', 'image' => 'https://picsum.photos/seed/gallery8/800/600'],
            ['title' => 'Halal Bihalal Warga', 'category' => 'Acara', 'image' => 'https://picsum.photos/seed/gallery9/800/600'],
        ];

        foreach ($dummy as $item) {
            Gallery::create($item);
        }
    }
}
