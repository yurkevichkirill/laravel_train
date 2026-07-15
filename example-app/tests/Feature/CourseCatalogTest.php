<?php

use Inertia\Testing\AssertableInertia as Assert;

test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('guest can view the course catalog', function () {
    $this->get(route('courses.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('courses/index')
            ->has('courses', 2)
            ->where('courses.0.slug', 'laravel-foundations')
        );
});
