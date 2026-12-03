@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-name', 'Categories')

@section('content')
<div class="categories-page">

    @if(session('success'))
        <div class="categories-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
            <button type="button" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    @if(session('error'))
        <div class="categories-alert danger">
            <i class="fa-solid fa-triangle-exclamation"></i>
            {{ session('error') }}
            <button type="button" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <section class="categories-hero">
        <div class="categories-hero-glow"></div>
        <div class="categories-hero-content">
            <div class="categories-eyebrow"><span></span> NASCODE / ORGANIZATION</div>
            <h1>Categories <span>Management.</span></h1>
            <p>Give every project a place. Organize your work, build structure, and keep your portfolio beautifully organized.</p>
            <div class="categories-hero-tags">
                <span><i class="fa-solid fa-folder-tree"></i> Smart organization</span>
                <span><i class="fa-solid fa-diagram-project"></i> Project connections</span>
            </div>
        </div>
        <div class="categories-hero-art">
            <div class="category-orbit orbit-a"></div>
            <div class="category-orbit orbit-b"></div>
            <div class="category-folder-art"><i class="fa-solid fa-folder-open"></i></div>
            <span class="category-art-tag art-a">ORGANIZE</span>
            <span class="category-art-tag art-b">CREATE</span>
        </div>
    </section>

    <div class="categories-heading-row">
        <div>
            <div class="categories-kicker">OVERVIEW</div>
            <h2>Your workspace structure</h2>
            <p>Manage the categories that organize your projects.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="categories-primary-button">
            <i class="fa-solid fa-plus"></i> New Category
        </a>
    </div>

    <div class="categories-stats">
        <div class="category-stat-card">
            <div class="category-stat-icon"><i class="fa-solid fa-folder"></i></div>
            <div><span>Total Categories</span><strong>{{ $stats['total'] }}</strong><small>All collections</small></div>
        </div>
        <div class="category-stat-card">
            <div class="category-stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div><span>Active</span><strong>{{ $stats['active'] }}</strong><small>Visible categories</small></div>
        </div>
        <div class="category-stat-card">
            <div class="category-stat-icon"><i class="fa-solid fa-circle-pause"></i></div>
            <div><span>Inactive</span><strong>{{ $stats['inactive'] }}</strong><small>Hidden categories</small></div>
        </div>
        <div class="category-stat-card">
            <div class="category-stat-icon"><i class="fa-solid fa-diagram-project"></i></div>
            <div><span>Organized Projects</span><strong>{{ $stats['projects'] }}</strong><small>Across all categories</small></div>
        </div>
    </div>

    <section class="categories-library">
        <div class="categories-library-heading">
            <div>
                <div class="categories-kicker">YOUR COLLECTION</div>
                <h2>All categories <span>{{ $categories->total() }}</span></h2>
            </div>
            <div class="categories-live"><span></span> LIVE DATABASE</div>
        </div>

        <form method="GET" action="{{ route('admin.categories.index') }}" class="categories-toolbar">
            <div class="categories-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search categories...">
            </div>
            <select name="status">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="categories-filter-button"><i class="fa-solid fa-sliders"></i> Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.categories.index') }}" class="categories-clear">Clear</a>
            @endif
        </form>

        @if($categories->count())
            <div class="categories-grid">
                @foreach($categories as $category)
                    <article class="category-card">
                        <div class="category-card-top">
                            <div class="category-folder-icon"><i class="fa-solid fa-folder"></i></div>
                            <span class="category-status {{ $category->is_active ? 'active' : 'inactive' }}">
                                <span></span>{{ $category->is_active ? 'ACTIVE' : 'INACTIVE' }}
                            </span>
                        </div>

                        <div class="category-card-content">
                            <div class="category-card-label">CATEGORY #{{ str_pad($category->id, 3, '0', STR_PAD_LEFT) }}</div>
                            <h3>{{ $category->name_en }}</h3>
                            <p class="category-ar-name" dir="rtl">{{ $category->name_ar }}</p>

                            @if($category->description_en || $category->description_ar)
                                <p class="category-description">
                                    {{ \Illuminate\Support\Str::limit($category->description_en ?: $category->description_ar, 100) }}
                                </p>
                            @else
                                <p class="category-description empty-description">No description added yet.</p>
                            @endif
                        </div>

                        <div class="category-project-count">
                            <div class="category-project-count-icon"><i class="fa-solid fa-diagram-project"></i></div>
                            <div><strong>{{ $category->projects_count }}</strong><span>Projects assigned</span></div>
                            <div class="category-count-decoration"><i class="fa-solid fa-arrow-up-right-dots"></i></div>
                        </div>

                        <div class="category-card-footer">
                            <span><i class="fa-solid fa-fingerprint"></i> {{ $category->slug }}</span>
                            <div class="category-actions">
                                <a href="{{ route('admin.categories.edit', $category) }}" title="Edit category"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Delete this category? Categories containing projects cannot be deleted.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete category"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="categories-pagination">{{ $categories->links() }}</div>
        @else
            <div class="categories-empty">
                <div><i class="fa-solid fa-folder-open"></i></div>
                <h3>No categories found</h3>
                <p>Create your first category and start organizing your projects.</p>
                <a href="{{ route('admin.categories.create') }}" class="categories-primary-button">
                    <i class="fa-solid fa-plus"></i> Create Category
                </a>
            </div>
        @endif
    </section>
</div>
@endsection