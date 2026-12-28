<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectsController extends Controller
{
    /**
     * Display all projects in the public collection.
     */
    public function index(Request $request): View
    {
        // Get active categories that contain projects.
        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('projects', fn ($query) => $query->where('is_published', true))
            ->withCount([
                'projects' => fn ($query) => $query->where('is_published', true),
            ])
            ->orderBy('name_en')
            ->get();

        // Read the selected category from the URL.
        $categorySlug = $request->query('category');

        $currentCategory = $categories->firstWhere(
            'slug',
            $categorySlug
        );

        // Ignore invalid or inactive category slugs.
        if ($categorySlug && ! $currentCategory) {
            $categorySlug = null;
        }

        /*
         * Identify the featured project on every unfiltered page.
         * This allows us to exclude it from pagination consistently.
         */
        $featuredCandidate = null;
        $featuredProjectId = null;

        if (! $categorySlug) {
            $featuredCandidate = Project::query()
                ->where('is_published', true)
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->first();

            $featuredProjectId = $featuredCandidate?->id;
        }

        // Display the featured project separately on page one only.
        $featuredProject = $request->integer('page', 1) === 1
            ? $featuredCandidate?->load(['category', 'skills'])
            : null;

        $projectsQuery = Project::query()
            ->where('is_published', true)
            ->with(['category', 'skills'])
            ->when($categorySlug, function ($query) use ($categorySlug) {
                $query->whereHas('category', function ($categoryQuery) use ($categorySlug) {
                    $categoryQuery->where('slug', $categorySlug);
                });
            })
            ->when($featuredProjectId, function ($query) use ($featuredProjectId) {
                $query->where('id', '!=', $featuredProjectId);
            })
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id');

        // Paginate the collection and preserve query parameters.
        $projects = $projectsQuery
            ->paginate(9)
            ->withQueryString();

        $totalProjects = Project::query()
            ->where('is_published', true)
            ->count();

        return view('pages.projects.index', compact(
            'projects',
            'categories',
            'currentCategory',
            'categorySlug',
            'featuredProject',
            'totalProjects'
        ));
    }

    /**
     * Display project details.
     */
    public function show(string $slug): View
    {
        $project = Project::query()
            ->where('is_published', true)
            ->where('slug', $slug)
            ->with(['category', 'skills'])
            ->firstOrFail();

        // Find other projects from the same category.
        $relatedProjectsQuery = Project::query()
            ->where('is_published', true)
            ->where('id', '!=', $project->id);

        if ($project->category_id) {
            $relatedProjectsQuery->where(
                'category_id',
                $project->category_id
            );
        }

        $relatedProjects = $relatedProjectsQuery
            ->with(['category', 'skills'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(3)
            ->get();

        return view('pages.projects.show', compact(
            'project',
            'relatedProjects'
        ));
    }
}
