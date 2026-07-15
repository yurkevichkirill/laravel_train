<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CourseCatalogController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): Response
    {
        return Inertia::render('courses/index', [
            'courses' => [
                [
                    'slug' => 'laravel-foundations',
                    'title' => 'Laravel',
                    'level' => '1',
                ],
                [
                    'slug' => 'Symfony intermediate',
                    'title' => 'Symfony',
                    'level' => '3',
                ],
            ],
        ]);
    }
}
