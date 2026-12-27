@extends('admin.layouts.app')

@section('title', 'Projects')
@section('page-name', 'Projects')

@section('content')

@if(session('success'))
    <div class="project-alert success-alert">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
        <button type="button" onclick="this.parentElement.remove()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

<div class="projects-heading">
    <div>
        <div class="eyebrow"><span class="eyebrow-line"></span> PORTFOLIO MANAGEMENT</div>
        <h1>Projects <span class="heading-count">{{ $stats['total'] }}</span></h1>
        <p>Showcase your work, manage your portfolio, and organize your projects.</p>
    </div>

    <a href="{{ route('admin.projects.create') }}" class="project-create-button">
        <i class="fa-solid fa-plus"></i>
        <span>New Project</span>
    </a>
</div>

<div class="project-stat-grid">
    <div class="project-stat-card">
        <div class="project-stat-icon gold"><i class="fa-solid fa-folder-open"></i></div>
        <div><span>Total Projects</span><strong>{{ number_format($stats['total']) }}</strong></div>
    </div>

    <div class="project-stat-card">
        <div class="project-stat-icon green"><i class="fa-solid fa-globe"></i></div>
        <div><span>Published</span><strong>{{ number_format($stats['published']) }}</strong></div>
    </div>

    <div class="project-stat-card">
        <div class="project-stat-icon blue"><i class="fa-regular fa-file-lines"></i></div>
        <div><span>Drafts</span><strong>{{ number_format($stats['drafts']) }}</strong></div>
    </div>

    <div class="project-stat-card">
        <div class="project-stat-icon purple"><i class="fa-solid fa-star"></i></div>
        <div><span>Featured</span><strong>{{ number_format($stats['featured']) }}</strong></div>
    </div>
</div>

<section class="projects-workspace">

    <div class="projects-toolbar">
        <div class="toolbar-title">
            <h2>All projects</h2>
            <span>{{ $projects->total() }} results</span>
        </div>

        <form action="{{ route('admin.projects.index') }}" method="GET" class="project-filters">

            <div class="project-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search projects..."
                    aria-label="Search projects"
                >
            </div>

            <select name="status" aria-label="Filter by status">
                <option value="">All statuses</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Drafts</option>
            </select>

            <select name="category" aria-label="Filter by category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string)request('category') === (string)$category->id)>
                        {{ $category->name_en ?: $category->name_ar }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="filter-button">
                <i class="fa-solid fa-filter"></i>
                <span>Filter</span>
            </button>

            @if(request()->hasAny(['search', 'status', 'category']))
                <a href="{{ route('admin.projects.index') }}" class="clear-filters">Clear</a>
            @endif
        </form>
    </div>

    @if($projects->count())
        <div class="projects-card-grid">

            @foreach($projects as $project)
                <article class="portfolio-project-card">

                    <div class="portfolio-project-image">
                        @if($project->image)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image) }}"
                                alt="{{ $project->title_en }}"
                                loading="lazy"
                            >
                        @else
                            <div class="project-image-placeholder">
                                <i class="fa-solid fa-code"></i>
                                <span>NASCODE PROJECT</span>
                            </div>
                        @endif

                        <div class="project-image-badges">
                            @if($project->is_featured)
                                <span class="featured-badge"><i class="fa-solid fa-star"></i> Featured</span>
                            @endif

                            <span class="visibility-badge {{ $project->is_published ? 'is-published' : 'is-draft' }}">
                                {{ $project->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                    </div>

                    <div class="portfolio-project-body">

                        <div class="portfolio-project-meta">
                            <span>{{ $project->category?->name_en ?: $project->category?->name_ar ?: 'Uncategorized' }}</span>
                            <span class="project-id">#{{ str_pad($project->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <h3>{{ $project->title_en }}</h3>
                        <p class="project-ar-title" dir="rtl">{{ $project->title_ar }}</p>

                        <p class="portfolio-project-description">
                            {{ \Illuminate\Support\Str::limit($project->description_en ?: $project->description_ar, 105) }}
                        </p>

                        <div class="project-card-footer">
                            <div class="project-card-skills">
                                <i class="fa-solid fa-code"></i>
                                {{ $project->skills_count }} skills
                            </div>

                            <div class="project-card-actions">
                                <a href="{{ route('admin.projects.edit', $project) }}" class="project-action edit" title="Edit project" aria-label="Edit project">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form
                                    action="{{ route('admin.projects.destroy', $project) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this project? This action cannot be undone.')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="project-action delete" title="Delete project" aria-label="Delete project">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </article>
            @endforeach

        </div>

        <div class="projects-pagination">
            {{ $projects->links() }}
        </div>

    @else

        <div class="projects-empty">
            <div class="empty-illustration">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <h3>{{ request()->hasAny(['search', 'status', 'category']) ? 'No matching projects' : 'Your portfolio starts here' }}</h3>
            <p>
                {{ request()->hasAny(['search', 'status', 'category']) ? 'Try changing your filters or search terms.' : 'Add your first project and start building your professional portfolio.' }}
            </p>

            @if(!request()->hasAny(['search', 'status', 'category']))
                <a href="{{ route('admin.projects.create') }}" class="project-create-button">
                    <i class="fa-solid fa-plus"></i>
                    Create your first project
                </a>
            @else
                <a href="{{ route('admin.projects.index') }}" class="clear-filters">Clear filters</a>
            @endif
        </div>

    @endif

</section>

@endsection
