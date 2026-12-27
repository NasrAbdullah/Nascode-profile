
@extends('layouts.public')

@push('styles')
    @vite('resources/css/pages/projects.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/projects.js')
@endpush

@section('content')
@php
    $statusLabels = [
        'completed' => ['ar' => 'مكتمل', 'en' => 'Completed'],
        'in_progress' => ['ar' => 'قيد التطوير', 'en' => 'In Progress'],
        'planned' => ['ar' => 'مخطط له', 'en' => 'Planned'],
    ];
@endphp

<main class="ncp-page">

    {{-- HERO: NASCODE CREATIVE SPACE --}}
    <section class="ncp-hero">
        <div class="ncp-hero-noise"></div>
        <div class="ncp-hero-glow ncp-hero-glow-one"></div>
        <div class="ncp-hero-glow ncp-hero-glow-two"></div>

        <div class="ncp-hero-inner">

            <div class="ncp-hero-copy">
                <div class="ncp-eyebrow">
                    <span class="ncp-eyebrow-line"></span>
                    <span data-language-ar="مساحة الإبداع والتطوير"
                          data-language-en="A SPACE FOR CREATION">
                        مساحة الإبداع والتطوير
                    </span>
                    <span class="ncp-eyebrow-dot"></span>
                </div>

                <h1 class="ncp-hero-title">
                    <span data-language-ar="أفكار"
                          data-language-en="Ideas">
                        أفكار
                    </span>
                    <span class="ncp-title-outline"
                          data-language-ar="تصبح"
                          data-language-en="become">
                        تصبح
                    </span>
                    <span class="ncp-title-accent"
                          data-language-ar="واقعاً."
                          data-language-en="reality.">
                        واقعاً.
                    </span>
                </h1>

                <p class="ncp-hero-description"
                   data-language-ar="هنا نعرض مجموعة من المشاريع والتجارب التي بنيناها بشغف، من الفكرة الأولى إلى حلول رقمية تجمع بين الإبداع والتقنية."
                   data-language-en="A collection of projects and experiments built with passion — from the first idea to digital experiences shaped by creativity and technology.">
                    هنا نعرض مجموعة من المشاريع والتجارب التي بنيناها بشغف، من الفكرة الأولى إلى حلول رقمية تجمع بين الإبداع والتقنية.
                </p>

                <div class="ncp-hero-actions">
                    <a href="#ncp-collection" class="ncp-hero-button">
                        <span data-language-ar="اكتشف أعمالنا"
                              data-language-en="Explore our work">
                            اكتشف أعمالنا
                        </span>
                        <i class="fa-solid fa-arrow-down"></i>
                    </a>

                    <span class="ncp-hero-note">
                        <span class="ncp-live-dot"></span>
                        <span data-language-ar="أفكار تتحول إلى تجارب"
                              data-language-en="Ideas into experiences">
                            أفكار تتحول إلى تجارب
                        </span>
                    </span>
                </div>
            </div>

            {{-- KINETIC ORBIT --}}
            <div class="ncp-hero-art" aria-hidden="true">
                <div class="ncp-orbit ncp-orbit-outer">
                    <span class="ncp-orbit-marker"></span>
                </div>

                <div class="ncp-orbit ncp-orbit-middle">
                    <span class="ncp-orbit-marker"></span>
                </div>

                <div class="ncp-orbit ncp-orbit-inner"></div>

                <div class="ncp-orbit-core">
                    <span class="ncp-core-symbol">N<span>.</span></span>
                    <span class="ncp-core-caption">NASCODE</span>
                </div>

                <div class="ncp-floating-chip ncp-chip-code">
                    <i class="fa-solid fa-code"></i>
                    <span>BUILD</span>
                </div>

                <div class="ncp-floating-chip ncp-chip-idea">
                    <i class="fa-regular fa-lightbulb"></i>
                    <span>IDEAS</span>
                </div>

                <div class="ncp-floating-chip ncp-chip-create">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>CREATE</span>
                </div>

                <span class="ncp-art-cross ncp-cross-one">+</span>
                <span class="ncp-art-cross ncp-cross-two">+</span>
                <span class="ncp-art-star">✳</span>
            </div>

            <div class="ncp-hero-bottom">
                <div class="ncp-hero-index">
                    <span>01</span>
                    <span class="ncp-index-line"></span>
                    <span>04</span>
                </div>

                <div class="ncp-hero-count">
                    <strong>{{ $totalProjects }}</strong>
                    <span data-language-ar="مشروع وتجربة"
                          data-language-en="PROJECTS & EXPERIMENTS">
                        مشروع وتجربة
                    </span>
                </div>

                <span class="ncp-scroll-hint">
                    <span data-language-ar="مرر للاستكشاف"
                          data-language-en="SCROLL TO EXPLORE">
                        مرر للاستكشاف
                    </span>
                    <i class="fa-solid fa-arrow-down-long"></i>
                </span>
            </div>
        </div>
    </section>


    {{-- FEATURED PROJECT --}}
    @if ($featuredProject)
        <section class="ncp-featured-section">
            <div class="ncp-container">

                <div class="ncp-section-heading">
                    <div>
                        <span class="ncp-section-kicker">
                            <span class="ncp-kicker-dot"></span>
                            <span data-language-ar="اختيار خاص"
                                  data-language-en="SELECTED WORK">
                                اختيار خاص
                            </span>
                        </span>

                        <h2 data-language-ar="في الواجهة."
                            data-language-en="In the spotlight.">
                            في الواجهة.
                        </h2>
                    </div>

                    <span class="ncp-section-number">01 / FEATURED</span>
                </div>

                <a href="{{ route('projects.show', $featuredProject->slug) }}"
                   class="ncp-featured-card">

                    <div class="ncp-featured-visual">
                        @if ($featuredProject->image)
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($featuredProject->image) }}"
                                alt="{{ $featuredProject->title_ar }}"
                                loading="lazy"
                            >
                        @else
                            <div class="ncp-image-placeholder">
                                <span>NC<span>.</span></span>
                                <i class="fa-solid fa-code"></i>
                            </div>
                        @endif

                        <div class="ncp-featured-image-shade"></div>

                        <span class="ncp-featured-tag">
                            <i class="fa-solid fa-sparkles"></i>
                            <span data-language-ar="المشروع المميز"
                                  data-language-en="FEATURED PROJECT">
                                المشروع المميز
                            </span>
                        </span>

                        <span class="ncp-featured-open">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </span>

                        <span class="ncp-featured-image-index">N° 01</span>
                    </div>

                    <div class="ncp-featured-content">
                        <div class="ncp-project-meta">
                            @if ($featuredProject->category)
                                <span
                                    data-language-ar="{{ $featuredProject->category->name_ar }}"
                                    data-language-en="{{ $featuredProject->category->name_en }}">
                                    {{ $featuredProject->category->name_ar }}
                                </span>
                            @endif

                            <span class="ncp-meta-divider"></span>

                            <span
                                data-language-ar="{{ $statusLabels[$featuredProject->status]['ar'] ?? $featuredProject->status }}"
                                data-language-en="{{ $statusLabels[$featuredProject->status]['en'] ?? $featuredProject->status }}">
                                {{ $statusLabels[$featuredProject->status]['ar'] ?? $featuredProject->status }}
                            </span>
                        </div>

                        <h3
                            data-project-ar="{{ $featuredProject->title_ar }}"
                            data-project-en="{{ $featuredProject->title_en }}">
                            {{ $featuredProject->title_ar }}
                        </h3>

                        <p
                            data-project-ar="{{ $featuredProject->description_ar }}"
                            data-project-en="{{ $featuredProject->description_en }}">
                            {{ \Illuminate\Support\Str::limit($featuredProject->description_ar, 180) }}
                        </p>

                        @if ($featuredProject->skills->isNotEmpty())
                            <div class="ncp-tech-list">
                                @foreach ($featuredProject->skills->take(5) as $skill)
                                    <span
                                        data-language-ar="{{ $skill->name_ar }}"
                                        data-language-en="{{ $skill->name_en }}">
                                        {{ $skill->name_ar }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="ncp-featured-footer">
                            <span data-language-ar="اكتشف تفاصيل المشروع"
                                  data-language-en="Discover this project">
                                اكتشف تفاصيل المشروع
                            </span>
                            <i class="fa-solid fa-arrow-left"></i>
                        </div>
                    </div>
                </a>
            </div>
        </section>
    @endif


    {{-- PROJECT COLLECTION --}}
    <section class="ncp-collection-section" id="ncp-collection">
        <div class="ncp-container">

            <div class="ncp-collection-top">
                <div>
                    <span class="ncp-section-kicker">
                        <span class="ncp-kicker-dot"></span>
                        <span data-language-ar="من الفكرة إلى التنفيذ"
                              data-language-en="FROM IDEA TO EXECUTION">
                            من الفكرة إلى التنفيذ
                        </span>
                    </span>

                    <h2 data-language-ar="أعمال تستحق أن تُرى."
                        data-language-en="Made to be seen.">
                        أعمال تستحق أن تُرى.
                    </h2>

                    <p data-language-ar="كل مشروع يحمل فكرة، وكل تجربة تضيف شيئاً جديداً إلى الرحلة."
                       data-language-en="Every project carries an idea. Every experiment adds something new to the journey.">
                        كل مشروع يحمل فكرة، وكل تجربة تضيف شيئاً جديداً إلى الرحلة.
                    </p>
                </div>

                <div class="ncp-results-counter">
                    <strong>{{ $projects->total() }}</strong>
                    <span data-language-ar="نتيجة"
                          data-language-en="RESULTS">
                        نتيجة
                    </span>
                </div>
            </div>

            {{-- FILTERS --}}
            <nav class="ncp-filters" aria-label="Project categories">
                <a href="{{ route('projects.index') }}"
                   class="ncp-filter {{ !$categorySlug ? 'is-active' : '' }}"
                   @if (!$categorySlug) aria-current="page" @endif>
                    <span data-language-ar="جميع الأعمال"
                          data-language-en="All work">
                        جميع الأعمال
                    </span>
                    <span class="ncp-filter-count">{{ $totalProjects }}</span>
                </a>

                @foreach ($categories as $category)
                    <a href="{{ route('projects.index', ['category' => $category->slug]) }}"
                       class="ncp-filter {{ $categorySlug === $category->slug ? 'is-active' : '' }}"
                       @if ($categorySlug === $category->slug) aria-current="page" @endif>
                        <span
                            data-language-ar="{{ $category->name_ar }}"
                            data-language-en="{{ $category->name_en }}">
                            {{ $category->name_ar }}
                        </span>
                    </a>
                @endforeach
            </nav>

            {{-- PROJECT GRID --}}
            @if ($projects->isNotEmpty())
                <div class="ncp-project-grid">
                    @foreach ($projects as $index => $project)
                        <article @class([
                            'ncp-project-card',
                            'ncp-card-wide' => $index % 5 === 0,
                            'ncp-card-tall' => $index % 5 === 2,
                        ])>

                            <a href="{{ route('projects.show', $project->slug) }}"
                               class="ncp-project-image">

                                @if ($project->image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image) }}"
                                        alt="{{ $project->title_ar }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="ncp-image-placeholder">
                                        <span>NC<span>.</span></span>
                                        <i class="fa-solid fa-code"></i>
                                    </div>
                                @endif

                                <span class="ncp-project-image-shade"></span>

                                <span class="ncp-card-index">
                                    {{ str_pad($index + 1 + (($projects->currentPage() - 1) * $projects->perPage()), 2, '0', STR_PAD_LEFT) }}
                                </span>

                                @if ($project->is_featured)
                                    <span class="ncp-card-featured">
                                        <i class="fa-solid fa-sparkles"></i>
                                        <span data-language-ar="مميز"
                                              data-language-en="FEATURED">
                                            مميز
                                        </span>
                                    </span>
                                @endif

                                <span class="ncp-card-open">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </span>
                            </a>

                            <div class="ncp-project-card-body">
                                <div class="ncp-project-card-meta">
                                    @if ($project->category)
                                        <span
                                            class="ncp-card-category"
                                            data-language-ar="{{ $project->category->name_ar }}"
                                            data-language-en="{{ $project->category->name_en }}">
                                            {{ $project->category->name_ar }}
                                        </span>
                                    @else
                                        <span class="ncp-card-category"
                                              data-language-ar="متنوع"
                                              data-language-en="General">
                                            متنوع
                                        </span>
                                    @endif

                                    <span class="ncp-project-status status-{{ $project->status }}">
                                        <span class="ncp-status-dot"></span>
                                        <span
                                            data-language-ar="{{ $statusLabels[$project->status]['ar'] ?? $project->status }}"
                                            data-language-en="{{ $statusLabels[$project->status]['en'] ?? $project->status }}">
                                            {{ $statusLabels[$project->status]['ar'] ?? $project->status }}
                                        </span>
                                    </span>
                                </div>

                                <h3>
                                    <a
                                        href="{{ route('projects.show', $project->slug) }}"
                                        data-project-ar="{{ $project->title_ar }}"
                                        data-project-en="{{ $project->title_en }}">
                                        {{ $project->title_ar }}
                                    </a>
                                </h3>

                                <p
                                    class="ncp-project-excerpt"
                                    data-project-ar="{{ $project->description_ar }}"
                                    data-project-en="{{ $project->description_en }}">
                                    {{ \Illuminate\Support\Str::limit($project->description_ar, 115) }}
                                </p>

                                @if ($project->skills->isNotEmpty())
                                    <div class="ncp-tech-list">
                                        @foreach ($project->skills->take(3) as $skill)
                                            <span
                                                data-language-ar="{{ $skill->name_ar }}"
                                                data-language-en="{{ $skill->name_en }}">
                                                {{ $skill->name_ar }}
                                            </span>
                                        @endforeach

                                        @if ($project->skills->count() > 3)
                                            <span>+{{ $project->skills->count() - 3 }}</span>
                                        @endif
                                    </div>
                                @endif

                                <a href="{{ route('projects.show', $project->slug) }}"
                                   class="ncp-card-link">
                                    <span data-language-ar="استكشف المشروع"
                                          data-language-en="Explore project">
                                        استكشف المشروع
                                    </span>
                                    <i class="fa-solid fa-arrow-left"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($projects->hasPages())
                    <div class="ncp-pagination">
                        {{ $projects->links() }}
                    </div>
                @endif
            @else
                <div class="ncp-empty-state">
                    <div class="ncp-empty-orbit">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>

                    <h3 data-language-ar="لا توجد أعمال هنا بعد"
                        data-language-en="Nothing here just yet">
                        لا توجد أعمال هنا بعد
                    </h3>

                    <p data-language-ar="لم تتم إضافة مشاريع لهذا التصنيف حتى الآن. جرّب تصنيفاً آخر."
                       data-language-en="No projects have been added to this category yet. Try another category.">
                        لم تتم إضافة مشاريع لهذا التصنيف حتى الآن. جرّب تصنيفاً آخر.
                    </p>

                    <a href="{{ route('projects.index') }}" class="ncp-hero-button">
                        <span data-language-ar="عرض جميع الأعمال"
                              data-language-en="View all work">
                            عرض جميع الأعمال
                        </span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                </div>
            @endif
        </div>
    </section>


    {{-- CLOSING CTA --}}
    <section class="ncp-cta-section">
        <div class="ncp-container">
            <div class="ncp-cta-card">
                <div class="ncp-cta-glow"></div>
                <span class="ncp-cta-symbol">N<span>.</span></span>

                <span class="ncp-section-kicker">
                    <span class="ncp-kicker-dot"></span>
                    <span data-language-ar="لديك فكرة؟"
                          data-language-en="HAVE AN IDEA?">
                        لديك فكرة؟
                    </span>
                </span>

                <h2 data-language-ar="لنصنع شيئاً مختلفاً."
                    data-language-en="Let's create<br>something different.">
                    لنصنع شيئاً<br>مختلفاً.
                </h2>

                <p data-language-ar="كل عمل رائع يبدأ بفكرة. دعنا نحول فكرتك إلى تجربة رقمية تستحق أن تُرى."
                   data-language-en="Every great work starts with an idea. Let's turn yours into a digital experience worth seeing.">
                    كل عمل رائع يبدأ بفكرة. دعنا نحول فكرتك إلى تجربة رقمية تستحق أن تُرى.
                </p>

                <a href="{{ route('home') }}#contact" class="ncp-cta-button">
                    <span data-language-ar="ابدأ محادثة"
                          data-language-en="Start a conversation">
                        ابدأ محادثة
                    </span>
                    <i class="fa-solid fa-arrow-up-left-from-circle"></i>
                </a>
            </div>
        </div>
    </section>

</main>
@endsection
