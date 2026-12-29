<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        if (!Pengaturan::exists()) {
            Pengaturan::create([
                'name' => 'Sekolah Islam Terpadu Darul Hasan Padang Sidempuan',
                'logo' => null,
            ]);
        }
    }
}