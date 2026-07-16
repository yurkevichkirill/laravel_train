<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::query()->updateOrCreate(
            ['slug' => 'laravel-foundations'],
            [
                'title' => 'Laravel Foundations',
                'description' => '...',
                'level' => 'beginner',
                'published_at' => now()->subDay(),
            ],
        );
    }
}
