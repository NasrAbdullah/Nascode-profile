<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('category')
            ->withCount('skills')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title_ar', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'draft') {
                $query->where('is_published', false);
            }
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $projects = $query->paginate(9)->withQueryString();

        $categories = Category::orderBy('name_en')->get();

        $stats = [
            'total' => Project::count(),
            'published' => Project::where('is_published', true)->count(),
            'drafts' => Project::where('is_published', false)->count(),
            'featured' => Project::where('is_featured', true)->count(),
        ];

        return view('admin.projects.index', compact(
            'projects',
            'categories',
            'stats'
        ));
    }

    public function create()
    {
        $project = new Project();

        $categories = Category::orderBy('name_en')->get();
        $skills = Skill::orderBy('name_en')->get();

        return view('admin.projects.create', compact(
            'project',
            'categories',
            'skills'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        $project = new Project();

        $project->title_ar = $validated['title_ar'];
        $project->title_en = $validated['title_en'];
        $project->description_ar = $validated['description_ar'] ?? null;
        $project->description_en = $validated['description_en'] ?? null;
        $project->slug = $this->makeUniqueSlug(
            $validated['slug'] ?? '',
            $validated['title_en'],
            $validated['title_ar']
        );

        $project->category_id = $validated['category_id'] ?? null;
        $project->github_url = $validated['github_url'] ?? null;
        $project->live_url = $validated['live_url'] ?? null;
        $project->status = $validated['status'];
        $project->is_featured = $request->boolean('is_featured');
        $project->is_published = $request->boolean('is_published');
        $project->sort_order = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $project->image = $request->file('image')
                ->store('projects', 'public');
        }

        $project->save();

        $project->skills()->sync($validated['skills'] ?? []);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        $project->load('skills');

        $categories = Category::orderBy('name_en')->get();
        $skills = Skill::orderBy('name_en')->get();

        return view('admin.projects.edit', compact(
            'project',
            'categories',
            'skills'
        ));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $this->validateProject($request, $project);

        $project->title_ar = $validated['title_ar'];
        $project->title_en = $validated['title_en'];
        $project->description_ar = $validated['description_ar'] ?? null;
        $project->description_en = $validated['description_en'] ?? null;
        $project->slug = $this->makeUniqueSlug(
            $validated['slug'] ?? '',
            $validated['title_en'],
            $validated['title_ar'],
            $project->id
        );

        $project->category_id = $validated['category_id'] ?? null;
        $project->github_url = $validated['github_url'] ?? null;
        $project->live_url = $validated['live_url'] ?? null;
        $project->status = $validated['status'];
        $project->is_featured = $request->boolean('is_featured');
        $project->is_published = $request->boolean('is_published');
        $project->sort_order = $validated['sort_order'] ?? 0;

        $oldImage = $project->image;

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')
                ->store('projects', 'public');

            if ($newPath) {
                $project->image = $newPath;
            }
        }

        $project->save();

        if ($request->hasFile('image') && $oldImage && $oldImage !== $project->image) {
            Storage::disk('public')->delete($oldImage);
        }

        $project->skills()->sync($validated['skills'] ?? []);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        $project->skills()->detach();
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    private function validateProject(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],

            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],

            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('projects', 'slug')->ignore($project?->id),
            ],

            'category_id' => ['nullable', 'exists:categories,id'],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'github_url' => ['nullable', 'url', 'max:2048'],
            'live_url' => ['nullable', 'url', 'max:2048'],

            'status' => [
                'required',
                Rule::in(['completed', 'in_progress', 'planned']),
            ],

            'sort_order' => ['nullable', 'integer', 'min:0'],

            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
        ]);
    }

    private function makeUniqueSlug(
        string $requestedSlug,
        string $titleEn,
        string $titleAr,
        ?int $ignoreId = null
    ): string {
        $base = Str::slug($requestedSlug ?: $titleEn);

        if ($base === '') {
            $base = 'project-' . Str::random(8);
        }

        $slug = $base;
        $counter = 1;

        while (
            Project::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
