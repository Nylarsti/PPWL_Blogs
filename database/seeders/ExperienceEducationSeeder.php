<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceEducationSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            [
                'position' => 'Internship Graphic Designer',
                'company' => 'UGM Residence',
                'description' => 'Membantu dalam desain grafis untuk berbagai kegiatan dan publikasi.',
                'start_date' => '2025-10-01',
                'end_date' => '2026-06-30',
            ],
            [
                'position' => 'Internship Web Developer',
                'company' => 'PT. Darfa',
                'description' => 'Merancang frontend aplikasi web dan berkolaborasi dengan tim.',
                'start_date' => '2024-01-01',
                'end_date' => '2024-04-30',
            ]
        ];

        foreach ($experiences as $item) {
            Experience::updateOrCreate(
                [
                    'position' => $item['position'],
                    'company' => $item['company'],
                ],
                $item
            );
        }

        $educations = [
            [
                'institution' => 'Universitas Gadjah Mada',
                'degree' => 'Sarjana Terapan',
                'field_of_study' => 'Teknologi Rekayasa Perangkat Lunak',
                'description' => 'Fokus pada pengembangan aplikasi web, mobile Android, desain UI/UX, dan rekayasa perangkat lunak.',
                'start_date' => '2025-08-04',
                'end_date' => null,
            ],
            [
                'institution' => 'SMK Negeri 1 Cimahi',
                'degree' => 'SMK',
                'field_of_study' => 'Rekayasa Perangkat Lunak',
                'description' => 'Mempelajari dasar-dasar pemrograman, pengembangan aplikasi, dan rekayasa perangkat lunak.',
                'start_date' => '2021-07-01',
                'end_date' => '2024-05-31',
            ],
        ];

        foreach ($educations as $item) {
            Education::updateOrCreate(
                [
                    'institution' => $item['institution'],
                    'degree' => $item['degree'],
                ],
                $item
            );
        }
    }
}