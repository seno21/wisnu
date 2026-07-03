<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class MasterKategoriSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Gallery
            ['name' => 'Kegiatan', 'type' => 'gallery', 'sort_order' => 1],
            ['name' => 'Rapat', 'type' => 'gallery', 'sort_order' => 2],
            ['name' => 'Acara', 'type' => 'gallery', 'sort_order' => 3],
            ['name' => 'Keagamaan', 'type' => 'gallery', 'sort_order' => 4],
            ['name' => 'Kesehatan', 'type' => 'gallery', 'sort_order' => 5],
            ['name' => 'Sosialisasi', 'type' => 'gallery', 'sort_order' => 6],

            // Post
            ['name' => 'Berita', 'type' => 'post', 'sort_order' => 1],
            ['name' => 'Pengumuman', 'type' => 'post', 'sort_order' => 2],
            ['name' => 'Artikel', 'type' => 'post', 'sort_order' => 3],

            // Finance
            ['name' => 'Iuran Warga', 'type' => 'finance', 'sort_order' => 1],
            ['name' => 'Dana Desa', 'type' => 'finance', 'sort_order' => 3],
            ['name' => 'Operasional', 'type' => 'finance', 'sort_order' => 4],
            ['name' => 'Perawatan', 'type' => 'finance', 'sort_order' => 5],
            ['name' => 'Kegiatan', 'type' => 'finance', 'sort_order' => 6],

        ];

        foreach ($categories as $item) {
            Category::create($item);
        }
    }
}
