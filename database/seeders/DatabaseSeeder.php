<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Wisnu Yanuar',
            'email' => 'wisnu@mail.com',
            'password' => bcrypt('qwerty21'),
            'role' => 'admin',
        ]);


        User::factory()->create([
            'name' => 'IMAN SAUFIK SUASANA S.Kom, M.Kom',
            'email' => 'dosen@gmail.com',
            'password' => bcrypt('qwerty123'),
            'role' => 'admin',
        ]);

        
        $this->call([
            MasterKategoriSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
