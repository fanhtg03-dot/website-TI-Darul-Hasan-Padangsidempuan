<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun administrator Darul Hasan
        $this->call(AdminUserSeeder::class);

        // Membuat pengaturan awal website
        $this->call(PengaturanSeeder::class);
    }
}
