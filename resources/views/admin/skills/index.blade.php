@extends('admin.layouts.app')

@section('title', 'Skills')
@section('page-name', 'Skills')

@section('content')
<div class="skills-page">

    @if(session('success'))
        <div class="skills-alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
            <button type="button" onclick="this.parentElement.remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <div class="skills-hero">
        <div class="skills-hero-glow"></div>
        <div class="skills-hero-content">
            <div class="skills-eyebrow">
                <span></span> NASCODE / KNOWLEDGE BASE
            </div>
            <h1>Skills <span>Management.</span></h1>
            <p>Build your technical identity. Organize your expertise and showcase what you can do.</p>
            <div class="skills-hero-bottom">
                <span><i class="fa-solid fa-code"></i> Technical expertise</span>
                <span><i class="fa-solid fa-chart-line"></i> Proficiency tracking</span>
            </div>
        </div>
        <div class="skills-hero-art">
            <div class="skills-orbit orbit-one"></div>
            <div class="skills-orbit orbit-two"></div>
            <div class="skills-art-icon"><i class="fa-solid fa-code"></i></div>
            <span class="art-tag tag-one">DEVELOP</span>
            <span class="art-tag tag-two">CREATE</span>
            <span class="art-tag tag-three">LEARN</span>
        </div>
    </div>

    <div class="skills-heading-row">
        <div>
            <div class="skills-section-kicker">OVERVIEW</div>
            <h2>Your expertise at a glance</h2>
            <p>Track and manage your technical skills.</p>
        </div>
        <a href="{{ route('admin.skills.create') }}" class="skills-primary-button">
            <i class="fa-solid fa-plus"></i> Add New Skill
        </a>
    </div>

    <div class="skills-stats">
        <div class="skill-stat">
            <div class="skill-stat-icon"><i class="fa-solid fa-layer-group"></i></div>
            <div><span>Total Skills</span><strong>{{ $stats['total'] }}</strong></div>
            <small>All expertise</small>
        </div>
        <div class="skill-stat">
            <div class="skill-stat-icon"><i class="fa-solid fa-star"></i></div>
            <div><span>Featured</span><strong>{{ $stats['featured'] }}</strong></div>
            <small>Highlighted skills</small>
        </div>
        <div class="skill-stat">
            <div class="skill-stat-icon"><i class="fa-solid fa-folder-tree"></i></div>
            <div><span>Categories</span><strong>{{ $stats['categories'] }}</strong></div>
            <small>Knowledge groups</small>
        </div>
        <div class="skill-stat">
            <div class="skill-stat-icon"><i class="fa-solid fa-chart-simple"></i></div>
            <div><span>Average Level</span><strong>{{ $stats['average'] }}<small>%</small></strong></div>
            <small>Overall proficiency</small>
        </div>
    </div>

    <div class="skills-library">
        <div class="skills-library-heading">
            <div>
                <div class="skills-section-kicker">THE COLLECTION</div>
                <h2>Skill library <span>{{ $skills->total() }} skills</span></h2>
            </div>
            <div class="skills-live-label"><span></span> LIVE DATABASE</div>
        </div>

        <form method="GET" action="{{ route('admin.skills.index') }}" class="skills-toolbar">
            <div class="skills-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input name="search" value="{{ request('search') }}" placeholder="Search by skill name...">
            </div>
            <select name="category">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <select name="filter">
                <option value="">All skills</option>
                <option value="featured" @selected(request('filter') === 'featured')>Featured only</option>
            </select>
            <button type="submit" class="skills-filter-button"><i class="fa-solid fa-sliders"></i> Filter</button>
            @if(request()->hasAny(['search', 'category', 'filter']))
                <a href="{{ route('admin.skills.index') }}" class="skills-clear">Clear</a>
            @endif
        </form>

        @if($skills->count())
            <div class="skills-grid">
                @foreach($skills as $skill)
                    <article class="skill-card">
                        <div class="skill-card-top">
                            <div class="skill-icon-box">
                                <i class="{{ $skill->icon ?: 'fa-solid fa-code' }}"></i>
                            </div>
                            @if($skill->is_featured)
                                <span class="skill-featured"><i class="fa-solid fa-star"></i> FEATURED</span>
                            @else
                                <span class="skill-number">#{{ str_pad($skill->sort_order, 2, '0', STR_PAD_LEFT) }}</span>
                            @endif
                        </div>

                        <div class="skill-card-info">
                            <div class="skill-category">{{ $skill->category ?: 'GENERAL' }}</div>
                            <h3>{{ $skill->name_en }}</h3>
                            <p dir="rtl">{{ $skill->name_ar }}</p>
                        </div>

                        <div class="skill-progress-area">
                            <div class="skill-progress-label">
                                <span>Proficiency</span>
                                <strong>{{ $skill->proficiency !== null ? $skill->proficiency . '%' : 'Not set' }}</strong>
                            </div>
                            <div class="skill-progress-track">
                                <span style="width: {{ $skill->proficiency ?? 0 }}%"></span>
                            </div>
                        </div>

                        <div class="skill-card-footer">
                            <span><i class="fa-solid fa-fingerprint"></i> {{ $skill->slug }}</span>
                            <div class="skill-actions">
                                <a href="{{ route('admin.skills.edit', $skill) }}" title="Edit skill"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" onsubmit="return confirm('Delete this skill?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete skill"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="skills-pagination">{{ $skills->links() }}</div>
        @else
            <div class="skills-empty">
                <div><i class="fa-solid fa-code"></i></div>
                <h3>No skills found</h3>
                <p>Start building your technical identity by adding your first skill.</p>
                <a href="{{ route('admin.skills.create') }}" class="skills-primary-button">
                    <i class="fa-solid fa-plus"></i> Add your first skill
                </a>
            </div>
        @endif
    </div>
</div>
@endsection