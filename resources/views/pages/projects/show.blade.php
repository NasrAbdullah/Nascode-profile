@extends('layouts.public')

@section('title', ($project->title_en ?: $project->title_ar).' — NASCODE')
@section('description', \Illuminate\Support\Str::limit($project->description_en ?: $project->description_ar, 160))

@push('styles')
    @vite([
        'resources/css/pages/projects.css',
        'resources/css/pages/project-details.css',
    ])
@endpush

@section('content')
@php
    $statusLabels = [
        'completed' => ['ar' => 'مكتمل', 'en' => 'Completed'],
        'in_progress' => ['ar' => 'قيد التطوير', 'en' => 'In progress'],
        'planned' => ['ar' => 'مخطط له', 'en' => 'Planned'],
    ];

    $status = $statusLabels[$project->status] ?? [
        'ar' => $project->status,
        'en' => $project->status,
    ];
@endphp

<div class="npg npg-case">
    <header class="npg-case-hero">
        <div class="npg-shell">
            <nav class="npg-case-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('projects.index') }}">
                    <span aria-hidden="true">←</span>
                    <span data-language-ar="معرض المشاريع" data-language-en="Project archive">معرض المشاريع</span>
                </a>
                <span aria-hidden="true">/</span>
                <span>CASE FILE {{ str_pad((string) $project->id, 3, '0', STR_PAD_LEFT) }}</span>
            </nav>

            <div class="npg-case-hero__grid">
                <div class="npg-case-hero__copy">
                    <div class="npg-project-meta">
                        @if ($project->category)
                            <span class="npg-project-meta__category"
                                  data-language-ar="{{ $project->category->name_ar }}"
                                  data-language-en="{{ $project->category->name_en }}">
                                {{ $project->category->name_ar }}
                            </span>
                        @endif
                        <span class="npg-project-meta__divider" aria-hidden="true"></span>
                        <span class="npg-project-meta__status">
                            <i aria-hidden="true"></i>
                            <span data-language-ar="{{ $status['ar'] }}" data-language-en="{{ $status['en'] }}">{{ $status['ar'] }}</span>
                        </span>
                        @if ($project->is_featured)
                            <span class="npg-case-hero__featured">
                                <span aria-hidden="true">✦</span>
                                <span data-language-ar="مشروع مميز" data-language-en="Featured project">مشروع مميز</span>
                            </span>
                        @endif
                    </div>

                    <h1 class="npg-case-hero__title"
                        data-project-ar="{{ $project->title_ar }}"
                        data-project-en="{{ $project->title_en }}">
                        {{ $project->title_ar }}
                    </h1>

                    <p class="npg-case-hero__intro"
                       data-project-ar="{{ $project->description_ar }}"
                       data-project-en="{{ $project->description_en }}">
                        {{ $project->description_ar }}
                    </p>

                    <div class="npg-case-actions">
                        @if ($project->live_url)
                            <a class="npg-button npg-button--primary"
                               href="{{ $project->live_url }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <span data-language-ar="جرّب المشروع" data-language-en="Visit live project">جرّب المشروع</span>
                                <span class="npg-button__arrow" aria-hidden="true">↗</span>
                            </a>
                        @endif
                        @if ($project->github_url)
                            <a class="npg-button npg-button--outline"
                               href="{{ $project->github_url }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <span data-language-ar="استكشف المصدر" data-language-en="Explore source">استكشف المصدر</span>
                                <span class="npg-button__arrow" aria-hidden="true">↗</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="npg-case-hero__index" aria-hidden="true">
                    <span class="npg-case-hero__index-label">NASCODE / PROJECT</span>
                    <strong>{{ str_pad((string) $project->id, 2, '0', STR_PAD_LEFT) }}</strong>
                    <span class="npg-case-hero__index-rule"></span>
                    <span class="npg-case-hero__index-foot">DESIGN <i>·</i> ENGINEERING</span>
                </div>
            </div>
        </div>
    </header>

    <section class="npg-case-visual" aria-label="Project preview">
        <div class="npg-shell">
            <figure class="npg-case__image">
                @if ($project->image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image) }}"
                         alt="{{ $project->title_ar }} — {{ $project->title_en }}"
                         fetchpriority="high"
                         decoding="async">
                @else
                    <div class="npg-art-placeholder" aria-hidden="true">
                        <span>NC<span>.</span></span>
                        <small>PROJECT / {{ str_pad((string) $project->id, 3, '0', STR_PAD_LEFT) }}</small>
                    </div>
                @endif
                <figcaption>
                    <span>NASCODE <i>/</i> PROJECT STUDY</span>
                    <span>{{ str_pad((string) $project->id, 3, '0', STR_PAD_LEFT) }}</span>
                </figcaption>
            </figure>
        </div>
    </section>

    <section class="npg-case-content">
        <div class="npg-shell npg-case-content__grid">
            <article class="npg-case-story">
                <p class="npg-eyebrow">
                    <span>01</span>
                    <span data-language-ar="قصة المشروع" data-language-en="THE PROJECT STORY">قصة المشروع</span>
                </p>
                <h2 data-language-ar="من التحدي إلى التجربة." data-language-en="From challenge to experience.">
                    من التحدي إلى التجربة.
                </h2>
                <div class="npg-case-story__description">
                    <p data-project-ar="{{ $project->description_ar ?: 'لا يتوفر وصف إضافي لهذا المشروع حالياً.' }}"
                       data-project-en="{{ $project->description_en ?: 'No additional description is available for this project yet.' }}">
                        {{ $project->description_ar ?: 'لا يتوفر وصف إضافي لهذا المشروع حالياً.' }}
                    </p>
                </div>

                @if ($project->skills->isNotEmpty())
                    <div class="npg-case-skills">
                        <p class="npg-eyebrow">
                            <span>02</span>
                            <span data-language-ar="الأدوات والتقنيات" data-language-en="TOOLS & TECHNOLOGY">الأدوات والتقنيات</span>
                        </p>
                        <div class="npg-case-skills__list">
                            @foreach ($project->skills as $skill)
                                <span>
                                    <i aria-hidden="true">↗</i>
                                    <span data-language-ar="{{ $skill->name_ar }}" data-language-en="{{ $skill->name_en }}">
                                        {{ $skill->name_ar }}
                                    </span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            <aside class="npg-case-facts" aria-label="Project information">
                <p class="npg-eyebrow">
                    <span>INDEX</span>
                    <span data-language-ar="معلومات المشروع" data-language-en="PROJECT DETAILS">معلومات المشروع</span>
                </p>
                <dl>
                    <div>
                        <dt data-language-ar="اسم المشروع" data-language-en="Project">اسم المشروع</dt>
                        <dd data-project-ar="{{ $project->title_ar }}" data-project-en="{{ $project->title_en }}">{{ $project->title_ar }}</dd>
                    </div>
                    <div>
                        <dt data-language-ar="التصنيف" data-language-en="Discipline">التصنيف</dt>
                        <dd>
                            @if ($project->category)
                                <span data-language-ar="{{ $project->category->name_ar }}" data-language-en="{{ $project->category->name_en }}">
                                    {{ $project->category->name_ar }}
                                </span>
                            @else
                                <span data-language-ar="متنوع" data-language-en="General">متنوع</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt data-language-ar="الحالة" data-language-en="Status">الحالة</dt>
                        <dd data-language-ar="{{ $status['ar'] }}" data-language-en="{{ $status['en'] }}">{{ $status['ar'] }}</dd>
                    </div>
                    <div>
                        <dt data-language-ar="أضيف في" data-language-en="Added">أضيف في</dt>
                        <dd dir="ltr">{{ $project->created_at?->format('M Y') }}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </section>

    @if ($relatedProjects->isNotEmpty())
        <section class="npg-related-section" aria-labelledby="npg-related-title">
            <div class="npg-shell">
                <div class="npg-section-head">
                    <div>
                        <p class="npg-eyebrow">
                            <span>KEEP EXPLORING</span>
                            <span data-language-ar="من الأرشيف" data-language-en="FROM THE ARCHIVE">من الأرشيف</span>
                        </p>
                        <h2 id="npg-related-title" data-language-ar="حكايات أخرى." data-language-en="More stories.">حكايات أخرى.</h2>
                    </div>
                    <a class="npg-text-link" href="{{ route('projects.index') }}">
                        <span data-language-ar="كل المشاريع" data-language-en="All projects">كل المشاريع</span>
                        <i aria-hidden="true">↗</i>
                    </a>
                </div>

                <div class="npg-related__grid">
                    @foreach ($relatedProjects as $index => $relatedProject)
                        <a class="npg-related-card" href="{{ route('projects.show', $relatedProject->slug) }}">
                            <span class="npg-related__number">0{{ $index + 1 }}</span>
                            <span class="npg-related__visual">
                                @if ($relatedProject->image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($relatedProject->image) }}"
                                         alt="{{ $relatedProject->title_ar }} — {{ $relatedProject->title_en }}"
                                         loading="lazy"
                                         decoding="async">
                                @else
                                    <span class="npg-art-placeholder" aria-hidden="true">
                                        <span>NC<span>.</span></span>
                                        <small>PROJECT / {{ str_pad((string) $relatedProject->id, 3, '0', STR_PAD_LEFT) }}</small>
                                    </span>
                                @endif
                            </span>
                            <span class="npg-related__body">
                                @if ($relatedProject->category)
                                    <span class="npg-related__category"
                                          data-language-ar="{{ $relatedProject->category->name_ar }}"
                                          data-language-en="{{ $relatedProject->category->name_en }}">
                                        {{ $relatedProject->category->name_ar }}
                                    </span>
                                @endif
                                <strong data-project-ar="{{ $relatedProject->title_ar }}"
                                        data-project-en="{{ $relatedProject->title_en }}">
                                    {{ $relatedProject->title_ar }}
                                </strong>
                                <span class="npg-text-link">
                                    <span data-language-ar="اكتشف" data-language-en="Discover">اكتشف</span>
                                    <i aria-hidden="true">↗</i>
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="npg-case-bottom">
        <div class="npg-shell">
            <a class="npg-button npg-button--outline" href="{{ route('projects.index') }}">
                <span aria-hidden="true">←</span>
                <span data-language-ar="العودة إلى معرض المشاريع" data-language-en="Back to the project archive">
                    العودة إلى معرض المشاريع
                </span>
            </a>
        </div>
    </section>
</div>
@endsection
