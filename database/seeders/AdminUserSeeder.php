<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@darulhasan.sch.id');

        // Periksa apakah akun admin sudah tersedia
        $admin = DB::table('users')
            ->where('email', $email)
            ->first();

        if ($admin) {
            $this->command->info('Akun administrator sudah tersedia.');
            return;
        }

        $password = env('ADMIN_PASSWORD');

        if (empty($password)) {
            throw new RuntimeException(
                'ADMIN_PASSWORD belum diatur di file .env'
            );
        }

        DB::table('users')->insert([
            'name' => env('ADMIN_NAME', 'Administrator'),
            'email' => $email,
            'password' => Hash::make($password),
            'roles' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Akun administrator berhasil dibuat.');
    }
}