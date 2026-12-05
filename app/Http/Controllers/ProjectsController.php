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
     *
     * Includes published and unpublished projects.
     */
    public function index(Request $request): View
    {
        // Get active categories that contain projects.
        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('projects')
            ->withCount('projects')
            ->orderBy('name_en')
            ->get();

        // Read the selected category from the URL.
        $categorySlug = $request->query('category');

        $currentCategory = $categories->firstWhere(
            'slug',
            $categorySlug
        );

        // Ignore invalid or inactive category slugs.
        if ($categorySlug && !$currentCategory) {
            $categorySlug = null;
        }

        /*
         * Identify the featured project on every unfiltered page.
         * This allows us to exclude it from pagination consistently.
         */
        $featuredCandidate = null;
        $featuredProjectId = null;

        if (!$categorySlug) {
            $featuredCandidate = Project::query()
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

        /*
         * Build the projects collection.
         * Do not filter by is_published:
         * this page intentionally displays all projects.
         */
        $projectsQuery = Project::query()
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

        // Count all projects, including unpublished projects.
        $totalProjects = Project::count();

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
     *
     * Includes published and unpublished projects.
     */
    public function show(string $slug): View
    {
        $project = Project::query()
            ->where('slug', $slug)
            ->with(['category', 'skills'])
            ->firstOrFail();

        // Find other projects from the same category.
        $relatedProjectsQuery = Project::query()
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
