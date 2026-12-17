<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class RandomPostSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 25; $i++) {
            Post::firstOrCreate(
                ['title' => "Uji Blog {$i}"],
                [
                    'description' => "Ini adalah konten pengujian untuk Uji Blog {$i}.",
                ]
            );
        }
    }
}