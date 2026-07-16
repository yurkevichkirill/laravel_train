<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CourseCatalogController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): Response
    {
        $courses = Course::query()
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('title')
            ->get([
                'slug',
                'title',
                'description',
                'level',
            ]);

        return Inertia::render('courses/index', [
            'courses' => $courses,
        ]);
    }
}
