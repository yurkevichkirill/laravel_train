<?php

use App\Models\Course;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

test('guest can view the course catalog', function () {
    Course::factory()->published()->create([
        'slug' => 'laravel-foundations',
        'title' => 'Laravel Foundations',
    ]);

    Course::factory()->published()->create([
        'slug' => 'symfony-intermediate',
        'title' => 'Symfony Intermediate',
    ]);

    Course::factory()->create([
        'slug' => 'draft-course',
    ]);

    Course::factory()->create([
        'slug' => 'scheduled-course',
        'published_at' => now()->addDay(),
    ]);

    $this->get(route('courses.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('courses/index')
            ->has('courses', 2)
            ->where('courses.0.slug', 'laravel-foundations')
            ->where('courses.1.slug', 'symfony-intermediate')
        );
});

test('published_at is cast to an immutable date', function () {
    $course = Course::factory()->published()->create([
        'slug' => 'react-basics',
        'title' => 'React Basics',
    ]);

    $reloadedCourse = Course::query()->findOrFail($course->id);

    expect($reloadedCourse->published_at)
        ->toBeInstanceOf(CarbonImmutable::class);
});
