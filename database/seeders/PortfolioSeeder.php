<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $catalogMap = [
            'Web Development' => ['Laravel', 'Tailwind CSS', 'PHP', 'MySQL', 'JavaScript', 'Docker'],
            'UI/UX Design' => ['Figma', 'Adobe XD', 'Maze', 'FigJam', 'Notion'],
            'Mobile App Android' => ['Kotlin', 'Jetpack Compose', 'Android Studio', 'Flutter', 'Firebase'],
            'Graphic Design' => ['Adobe Illustrator', 'Adobe Photoshop', 'Canva', 'CorelDRAW'],
        ];

        $categoryTechIds = [];

        foreach ($catalogMap as $categoryName => $tools) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );

            $toolIds = collect($tools)->map(function ($toolName) {
                return Technology::firstOrCreate(
                    ['slug' => Str::slug($toolName)],
                    ['name' => $toolName]
                )->id;
            })->toArray();

            $categoryTechIds[$category->id] = $toolIds;
        }

        $categoryIds = array_keys($categoryTechIds);
        $existingCount = Project::count();

        for ($i = $existingCount + 1; $i <= 20; $i++) {
            $catId = $categoryIds[($i - 1) % count($categoryIds)];
            $catName = Category::find($catId)->name;

            Project::create([
                'title' => "Studi Kasus {$catName} #{$i}",
                'category_id' => $catId,
                'short_description' => "Ringkasan proyek {$catName} ke-{$i} beserta proses perancangannya.",
                'description' => "Deskripsi lengkap proyek {$catName} ke-{$i}, mulai dari riset, implementasi, hingga hasil akhir.",
                'status' => 'published',
                'project_date' => now()->subDays($i * 5)->format('Y-m-d'),
                'is_featured' => $i <= 6,
                'project_url' => "https://example.com/demo-{$i}",
                'repository_url' => $catName === 'Graphic Design' ? null : "https://gitlab.com/username/project-{$i}",
            ]);
        }

        Project::all()->each(function (Project $project) use ($categoryTechIds) {
            $catId = $project->category_id ?? array_key_first($categoryTechIds);
            $availableTools = collect($categoryTechIds[$catId] ?? []);

            if ($availableTools->isNotEmpty()) {
                $picked = $availableTools->random(min(2, $availableTools->count()))->toArray();
                $project->technologies()->syncWithoutDetaching($picked);
            }
        });
    }
}