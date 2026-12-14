<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );

        $admin->role = 'admin';
        $admin->save();

        $this->call([
            RandomPostSeeder::class, // hapus baris ini jika filenya tidak ada
            PortfolioSeeder::class,
        ]);
    }
}