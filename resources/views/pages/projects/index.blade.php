@extends('layouts.public')

@section('title', 'Projects — NASCODE')
@section('description', 'A curated index of digital products, experiments, and systems built by NASCODE.')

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
        'in_progress' => ['ar' => 'قيد التطوير', 'en' => 'In progress'],
        'planned' => ['ar' => 'مخطط له', 'en' => 'Planned'],
    ];
@endphp

<div class="npg" aria-labelledby="npg-title">
    <header class="npg-hero">
        <div class="npg-shell">
            <div class="npg-hero__masthead">
                <span class="npg-micro">
                    <span class="npg-micro__mark" aria-hidden="true"></span>
                    NASCODE <span>/</span> DIGITAL WORKS
                </span>
                <span class="npg-hero__edition">PORTFOLIO INDEX <span>—</span> 2026</span>
            </div>

            <div class="npg-hero__grid">
                <div class="npg-hero__copy">
                    <p class="npg-eyebrow">
                        <span>01</span>
                        <span data-language-ar="مختارات من أعمالنا" data-language-en="A CURATED BODY OF WORK">
                            مختارات من أعمالنا
                        </span>
                    </p>

                    <h1 id="npg-title" class="npg-hero__title">
                        <span data-language-ar="أفكارٌ تُبنى" data-language-en="Ideas,">أفكارٌ تُبنى</span>
                        <span class="npg-hero__title-accent" data-language-ar="لتترك أثراً." data-language-en="engineered to matter.">لتترك أثراً.</span>
                    </h1>

                    <p class="npg-hero__intro"
                       data-language-ar="من أول سطرٍ في الكود إلى آخر تفصيلة في التجربة؛ هنا نعرض مشاريع تحوّل التحديات إلى منتجات رقمية واضحة، نافعة، ومصممة بعناية."
                       data-language-en="From the first line of code to the last interaction: a selection of digital products shaped around real problems, thoughtful design, and purposeful engineering.">
                        من أول سطرٍ في الكود إلى آخر تفصيلة في التجربة؛ هنا نعرض مشاريع تحوّل التحديات إلى منتجات رقمية واضحة، نافعة، ومصممة بعناية.
                    </p>

                    <a class="npg-button npg-button--primary" href="#npg-archive">
                        <span data-language-ar="استكشف المعرض" data-language-en="Explore the archive">استكشف المعرض</span>
                        <span class="npg-button__arrow" aria-hidden="true">↙</span>
                    </a>
                </div>

                <div class="npg-orbit" aria-hidden="true">
                    <div class="npg-orbit__ring npg-orbit__ring--outer"></div>
                    <div class="npg-orbit__ring npg-orbit__ring--middle"></div>
                    <div class="npg-orbit__ring npg-orbit__ring--inner"></div>
                    <span class="npg-orbit__node npg-orbit__node--one"></span>
                    <span class="npg-orbit__node npg-orbit__node--two"></span>
                    <span class="npg-orbit__node npg-orbit__node--three"></span>
                    <div class="npg-orbit__core">
                        <span>N<span class="npg-orbit__dot">.</span></span>
                        <small>IDEA → INTERFACE</small>
                    </div>
                    <span class="npg-orbit__coordinate npg-orbit__coordinate--one">24° 42′ N</span>
                    <span class="npg-orbit__coordinate npg-orbit__coordinate--two">DIGITAL / 01</span>
                    <span class="npg-orbit__cross npg-orbit__cross--one">＋</span>
                    <span class="npg-orbit__cross npg-orbit__cross--two">＋</span>
                </div>
            </div>

            <div class="npg-hero__footer">
                <div class="npg-hero__stat">
                    <strong>{{ str_pad((string) $totalProjects, 2, '0', STR_PAD_LEFT) }}</strong>
                    <span data-language-ar="مشاريع في هذا الفهرس" data-language-en="PROJECTS IN THIS INDEX">مشاريع في هذا الفهرس</span>
                </div>
                <p data-language-ar="كل مشروع فصلٌ جديد في رحلة بناء حلول رقمية ذات معنى." data-language-en="Every project is a new chapter in building digital work with meaning.">
                    كل مشروع فصلٌ جديد في رحلة بناء حلول رقمية ذات معنى.
                </p>
                <a class="npg-scroll-cue" href="#npg-featured">
                    <span data-language-ar="تابع إلى المختارات" data-language-en="SCROLL TO SELECTED WORK">تابع إلى المختارات</span>
                    <span aria-hidden="true">↓</span>
                </a>
            </div>
        </div>
    </header>

    @if ($featuredProject)
        <section class="npg-featured" id="npg-featured" aria-labelledby="npg-featured-title">
            <div class="npg-shell">
                <div class="npg-section-head">
                    <div>
                        <p class="npg-eyebrow">
                            <span>01 / 02</span>
                            <span data-language-ar="على الواجهة" data-language-en="IN FOCUS">على الواجهة</span>
                        </p>
                        <h2 id="npg-featured-title" data-language-ar="فكرةٌ أخذت شكلها." data-language-en="An idea, made tangible.">
                            فكرةٌ أخذت شكلها.
                        </h2>
                    </div>
                    <span class="npg-section-head__note">FEATURED PROJECT <i>↗</i></span>
                </div>

                <a class="npg-feature" href="{{ route('projects.show', $featuredProject->slug) }}"
                   aria-label="{{ $featuredProject->title_ar }} — {{ $featuredProject->title_en }}">
                    <div class="npg-feature__visual">
                        @if ($featuredProject->image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($featuredProject->image) }}"
                                 alt="{{ $featuredProject->title_ar }} — {{ $featuredProject->title_en }}"
                                 loading="lazy"
                                 decoding="async">
                        @else
                            <div class="npg-art-placeholder" aria-hidden="true">
                                <span>NC<span>.</span></span>
                                <small>PROJECT / {{ str_pad((string) $featuredProject->id, 3, '0', STR_PAD_LEFT) }}</small>
                            </div>
                        @endif
                        <span class="npg-feature__frame-label">NASCODE / SELECTED WORK</span>
                        <span class="npg-feature__frame-number">N° 01</span>
                    </div>

                    <div class="npg-feature__body">
                        <div class="npg-project-meta">
                            @if ($featuredProject->category)
                                <span class="npg-project-meta__category"
                                      data-language-ar="{{ $featuredProject->category->name_ar }}"
                                      data-language-en="{{ $featuredProject->category->name_en }}">
                                    {{ $featuredProject->category->name_ar }}
                                </span>
                            @endif
                            <span class="npg-project-meta__divider" aria-hidden="true"></span>
                            <span class="npg-project-meta__status">
                                <i aria-hidden="true"></i>
                                <span data-language-ar="{{ $statusLabels[$featuredProject->status]['ar'] ?? $featuredProject->status }}"
                                      data-language-en="{{ $statusLabels[$featuredProject->status]['en'] ?? $featuredProject->status }}">
                                    {{ $statusLabels[$featuredProject->status]['ar'] ?? $featuredProject->status }}
                                </span>
                            </span>
                        </div>

                        <h3 data-project-ar="{{ $featuredProject->title_ar }}"
                            data-project-en="{{ $featuredProject->title_en }}">
                            {{ $featuredProject->title_ar }}
                        </h3>

                        <p class="npg-feature__description"
                           data-project-ar="{{ \Illuminate\Support\Str::limit($featuredProject->description_ar, 180) }}"
                           data-project-en="{{ \Illuminate\Support\Str::limit($featuredProject->description_en, 180) }}">
                            {{ \Illuminate\Support\Str::limit($featuredProject->description_ar, 180) }}
                        </p>

                        @if ($featuredProject->skills->isNotEmpty())
                            <div class="npg-skills" aria-label="Project technologies">
                                @foreach ($featuredProject->skills->take(4) as $skill)
                                    <span data-language-ar="{{ $skill->name_ar }}" data-language-en="{{ $skill->name_en }}">
                                        {{ $skill->name_ar }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <span class="npg-text-link">
                            <span data-language-ar="اعرف قصة المشروع" data-language-en="Read the case study">اعرف قصة المشروع</span>
                            <i aria-hidden="true">↗</i>
                        </span>
                    </div>
                    <span class="npg-feature__watermark" aria-hidden="true">01</span>
                </a>
            </div>
        </section>
    @endif

    <section class="npg-archive" id="npg-archive" aria-labelledby="npg-archive-title">
        <div class="npg-shell">
            <div class="npg-archive__heading">
                <div>
                    <p class="npg-eyebrow">
                        <span>02 / 02</span>
                        <span data-language-ar="الأرشيف" data-language-en="THE ARCHIVE">الأرشيف</span>
                    </p>
                    <h2 id="npg-archive-title" data-language-ar="من الفكرة إلى الواقع." data-language-en="Built, not just imagined.">
                        من الفكرة إلى الواقع.
                    </h2>
                    <p data-language-ar="تصفّح المشاريع حسب المجال، ثم افتح أي مشروع لتكتشف تفاصيل الفكرة والتنفيذ."
                       data-language-en="Browse by discipline, then open a project to explore the thinking and craft behind it.">
                        تصفّح المشاريع حسب المجال، ثم افتح أي مشروع لتكتشف تفاصيل الفكرة والتنفيذ.
                    </p>
                </div>
                <div class="npg-archive__count" aria-label="Projects in this result">
                    <strong>{{ str_pad((string) $projects->total(), 2, '0', STR_PAD_LEFT) }}</strong>
                    <span data-language-ar="نتيجة" data-language-en="RESULTS">نتيجة</span>
                </div>
            </div>

            <nav class="npg-filters" aria-label="Project categories / تصنيفات المشاريع">
                <a href="{{ route('projects.index') }}"
                   class="npg-filter {{ !$categorySlug ? 'is-active' : '' }}"
                   @if (!$categorySlug) aria-current="page" @endif>
                    <span data-language-ar="كل الأعمال" data-language-en="All work">كل الأعمال</span>
                    <small>{{ $totalProjects }}</small>
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('projects.index', ['category' => $category->slug]) }}"
                       class="npg-filter {{ $categorySlug === $category->slug ? 'is-active' : '' }}"
                       @if ($categorySlug === $category->slug) aria-current="page" @endif>
                        <span data-language-ar="{{ $category->name_ar }}" data-language-en="{{ $category->name_en }}">
                            {{ $category->name_ar }}
                        </span>
                        <small>{{ $category->projects_count }}</small>
                    </a>
                @endforeach
            </nav>

            @if ($projects->isNotEmpty())
                <div class="npg-project-grid">
                    @foreach ($projects as $index => $project)
                        @php
                            $projectNumber = $index + 1 + (($projects->currentPage() - 1) * $projects->perPage());
                        @endphp
                        <article @class([
                            'npg-project',
                            'npg-project--large' => $index % 4 === 0 || $index % 4 === 3,
                            'npg-project--offset' => $index % 4 === 1 || $index % 4 === 2,
                        ])>
                            <a class="npg-project__visual"
                               href="{{ route('projects.show', $project->slug) }}"
                               aria-label="{{ $project->title_ar }} — {{ $project->title_en }}">
                                @if ($project->image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image) }}"
                                         alt="{{ $project->title_ar }} — {{ $project->title_en }}"
                                         loading="lazy"
                                         decoding="async">
                                @else
                                    <span class="npg-art-placeholder" aria-hidden="true">
                                        <span>NC<span>.</span></span>
                                        <small>PROJECT / {{ str_pad((string) $projectNumber, 3, '0', STR_PAD_LEFT) }}</small>
                                    </span>
                                @endif

                                <span class="npg-project__index">/{{ str_pad((string) $projectNumber, 2, '0', STR_PAD_LEFT) }}</span>
                                @if ($project->is_featured)
                                    <span class="npg-project__featured">
                                        <i aria-hidden="true">✦</i>
                                        <span data-language-ar="مختار" data-language-en="SELECTED">مختار</span>
                                    </span>
                                @endif
                                <span class="npg-project__open" aria-hidden="true">↗</span>
                            </a>

                            <div class="npg-project__body">
                                <div class="npg-project__meta">
                                    <span class="npg-project__category"
                                          data-language-ar="{{ $project->category?->name_ar ?? 'متنوع' }}"
                                          data-language-en="{{ $project->category?->name_en ?? 'General' }}">
                                        {{ $project->category?->name_ar ?? 'متنوع' }}
                                    </span>
                                    <span class="npg-project__status">
                                        <i aria-hidden="true"></i>
                                        <span data-language-ar="{{ $statusLabels[$project->status]['ar'] ?? $project->status }}"
                                              data-language-en="{{ $statusLabels[$project->status]['en'] ?? $project->status }}">
                                            {{ $statusLabels[$project->status]['ar'] ?? $project->status }}
                                        </span>
                                    </span>
                                </div>

                                <h3>
                                    <a href="{{ route('projects.show', $project->slug) }}"
                                       data-project-ar="{{ $project->title_ar }}"
                                       data-project-en="{{ $project->title_en }}">
                                        {{ $project->title_ar }}
                                    </a>
                                </h3>

                                <p class="npg-project__description"
                                   data-project-ar="{{ \Illuminate\Support\Str::limit($project->description_ar, 130) }}"
                                   data-project-en="{{ \Illuminate\Support\Str::limit($project->description_en, 130) }}">
                                    {{ \Illuminate\Support\Str::limit($project->description_ar, 130) }}
                                </p>

                                @if ($project->skills->isNotEmpty())
                                    <div class="npg-skills">
                                        @foreach ($project->skills->take(3) as $skill)
                                            <span data-language-ar="{{ $skill->name_ar }}" data-language-en="{{ $skill->name_en }}">
                                                {{ $skill->name_ar }}
                                            </span>
                                        @endforeach
                                        @if ($project->skills->count() > 3)
                                            <span class="npg-skills__more">+{{ $project->skills->count() - 3 }}</span>
                                        @endif
                                    </div>
                                @endif

                                <a class="npg-text-link" href="{{ route('projects.show', $project->slug) }}">
                                    <span data-language-ar="افتح المشروع" data-language-en="Open project">افتح المشروع</span>
                                    <i aria-hidden="true">↗</i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($projects->hasPages())
                    <nav class="npg-pagination" aria-label="Project pages">
                        {{ $projects->links() }}
                    </nav>
                @endif
            @else
                <div class="npg-empty">
                    <span class="npg-empty__index">00</span>
                    <p class="npg-eyebrow">
                        <span data-language-ar="لا توجد نتائج" data-language-en="NO RESULTS">لا توجد نتائج</span>
                    </p>
                    <h3 data-language-ar="هذا الفصل لم يُكتب بعد." data-language-en="This chapter is still unwritten.">
                        هذا الفصل لم يُكتب بعد.
                    </h3>
                    <p data-language-ar="لا توجد مشاريع ضمن هذا التصنيف الآن. استكشف بقية الأرشيف."
                       data-language-en="There are no projects in this category yet. Browse the full archive instead.">
                        لا توجد مشاريع ضمن هذا التصنيف الآن. استكشف بقية الأرشيف.
                    </p>
                    <a class="npg-button npg-button--outline" href="{{ route('projects.index') }}">
                        <span data-language-ar="عرض كل الأعمال" data-language-en="View all work">عرض كل الأعمال</span>
                        <span class="npg-button__arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
            @endif
        </div>
    </section>

    <section class="npg-cta" aria-labelledby="npg-cta-title">
        <div class="npg-shell">
            <div class="npg-cta__panel">
                <span class="npg-cta__index">NEXT / 01</span>
                <div class="npg-cta__mark" aria-hidden="true">N<span>.</span></div>
                <p class="npg-eyebrow">
                    <span class="npg-eyebrow__line"></span>
                    <span data-language-ar="والآن، دور فكرتك" data-language-en="YOUR IDEA, NEXT">والآن، دور فكرتك</span>
                </p>
                <h2 id="npg-cta-title" data-language-ar="لنصنع شيئاً يستحق أن يُرى." data-language-en="Let's build something worth seeing.">
                    لنصنع شيئاً يستحق أن يُرى.
                </h2>
                <p data-language-ar="أخبرنا عن الفكرة التي تعمل عليها، ولنبدأ من السؤال الصحيح."
                   data-language-en="Tell us what you are imagining, and we will start with the right question.">
                    أخبرنا عن الفكرة التي تعمل عليها، ولنبدأ من السؤال الصحيح.
                </p>
                <a class="npg-button npg-button--primary" href="{{ route('home') }}#contact">
                    <span data-language-ar="ابدأ محادثة" data-language-en="Start a conversation">ابدأ محادثة</span>
                    <span class="npg-button__arrow" aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
