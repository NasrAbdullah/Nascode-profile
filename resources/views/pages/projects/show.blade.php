
@extends('layouts.public')

@push('styles')
    @vite([
        'resources/css/pages/projects.css',
        'resources/css/pages/project-details.css',
    ])  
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

    $status = $statusLabels[$project->status] ?? [
        'ar' => $project->status,
        'en' => $project->status,
    ];
@endphp

<div class="ncp-page ncp-detail-page">

    {{-- DETAIL HERO --}}
    <section class="ncp-detail-hero">
        <div class="ncp-hero-grid"></div>
        <div class="ncp-hero-orb ncp-hero-orb-one"></div>

        <div class="ncp-container ncp-detail-hero-content">
            <a href="{{ route('projects.index') }}" class="ncp-back-link">
                <i class="fa-solid fa-arrow-right"></i>
                <span data-language-ar="العودة إلى المشاريع"
                      data-language-en="Back to Projects">
                    العودة إلى المشاريع
                </span>
            </a>

            <div class="ncp-detail-meta">
                @if ($project->category)
                    <span
                        data-language-ar="{{ $project->category->name_ar }}"
                        data-language-en="{{ $project->category->name_en }}">
                        {{ $project->category->name_ar }}
                    </span>
                @endif

                <span class="ncp-meta-separator"></span>

                <span
                    data-language-ar="{{ $status['ar'] }}"
                    data-language-en="{{ $status['en'] }}">
                    {{ $status['ar'] }}
                </span>

                @if ($project->is_featured)
                    <span class="ncp-detail-featured">
                        <i class="fa-solid fa-star"></i>
                        <span data-language-ar="مشروع مميز"
                              data-language-en="Featured">
                            مشروع مميز
                        </span>
                    </span>
                @endif
            </div>

            <h1
                class="ncp-detail-title"
                data-project-ar="{{ $project->title_ar }}"
                data-project-en="{{ $project->title_en }}">
                {{ $project->title_ar }}
            </h1>

            <p
                class="ncp-detail-intro"
                data-project-ar="{{ $project->description_ar }}"
                data-project-en="{{ $project->description_en }}">
                {{ $project->description_ar }}
            </p>

            <div class="ncp-detail-actions">
                @if ($project->live_url)
                    <a href="{{ $project->live_url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="ncp-primary-button">
                        <span data-language-ar="زيارة المشروع"
                              data-language-en="Visit Live Project">
                            زيارة المشروع
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                @endif

                @if ($project->github_url)
                    <a href="{{ $project->github_url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="ncp-secondary-button">
                        <i class="fa-brands fa-github"></i>
                        <span data-language-ar="عرض الكود المصدري"
                              data-language-en="View Source Code">
                            عرض الكود المصدري
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- MAIN PROJECT IMAGE --}}
    <section class="ncp-detail-visual-section">
        <div class="ncp-container">
            <div class="ncp-detail-visual">
                @if ($project->image)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image) }}"
                        alt="{{ $project->title_en }}"
                    >
                @else
                    <div class="ncp-image-placeholder">
                        <span>NC.</span>
                        <i class="fa-solid fa-code"></i>
                    </div>
                @endif

                <div class="ncp-detail-visual-caption">
                    <span>NASCODE / PROJECT SHOWCASE</span>
                    <span>{{ str_pad((string) $project->id, 3, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- PROJECT INFORMATION --}}
    <section class="ncp-detail-content-section">
        <div class="ncp-container ncp-detail-layout">

            <article class="ncp-detail-main">
                <span class="ncp-section-kicker"
                      data-language-ar="عن المشروع"
                      data-language-en="ABOUT THE PROJECT">
                    عن المشروع
                </span>

                <h2 data-language-ar="الفكرة والتنفيذ"
                    data-language-en="The Concept & Execution">
                    الفكرة والتنفيذ
                </h2>

                <div class="ncp-detail-description">
                    <p
                        data-project-ar="{{ $project->description_ar }}"
                        data-project-en="{{ $project->description_en }}">
                        {{ $project->description_ar ?: 'لا يتوفر وصف إضافي لهذا المشروع حالياً.' }}
                    </p>
                </div>

                @if ($project->skills->isNotEmpty())
                    <div class="ncp-detail-technologies">
                        <span class="ncp-section-kicker"
                              data-language-ar="التقنيات المستخدمة"
                              data-language-en="TECHNOLOGIES USED">
                            التقنيات المستخدمة
                        </span>

                        <h2 data-language-ar="الأدوات والتقنيات"
                            data-language-en="Tools & Technologies">
                            الأدوات والتقنيات
                        </h2>

                        <div class="ncp-detail-tech-grid">
                            @foreach ($project->skills as $skill)
                                <div class="ncp-detail-tech">
                                    <span class="ncp-detail-tech-icon">
                                        <i class="fa-solid fa-code"></i>
                                    </span>

                                    <span
                                        data-language-ar="{{ $skill->name_ar }}"
                                        data-language-en="{{ $skill->name_en }}">
                                        {{ $skill->name_ar }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            <aside class="ncp-detail-sidebar">
                <div class="ncp-info-panel">
                    <span class="ncp-section-kicker"
                          data-language-ar="معلومات المشروع"
                          data-language-en="PROJECT INFORMATION">
                        معلومات المشروع
                    </span>

                    <div class="ncp-info-item">
                        <span data-language-ar="اسم المشروع"
                              data-language-en="Project Name">
                            اسم المشروع
                        </span>
                        <strong
                            data-project-ar="{{ $project->title_ar }}"
                            data-project-en="{{ $project->title_en }}">
                            {{ $project->title_ar }}
                        </strong>
                    </div>

                    <div class="ncp-info-item">
                        <span data-language-ar="التصنيف"
                              data-language-en="Category">
                            التصنيف
                        </span>
                        <strong>
                            @if ($project->category)
                                <span
                                    data-language-ar="{{ $project->category->name_ar }}"
                                    data-language-en="{{ $project->category->name_en }}">
                                    {{ $project->category->name_ar }}
                                </span>
                            @else
                                <span data-language-ar="غير مصنف"
                                      data-language-en="Uncategorized">
                                    غير مصنف
                                </span>
                            @endif
                        </strong>
                    </div>

                    <div class="ncp-info-item">
                        <span data-language-ar="الحالة"
                              data-language-en="Status">
                            الحالة
                        </span>
                        <strong
                            data-language-ar="{{ $status['ar'] }}"
                            data-language-en="{{ $status['en'] }}">
                            {{ $status['ar'] }}
                        </strong>
                    </div>

                    <div class="ncp-info-item">
                        <span data-language-ar="تاريخ الإضافة"
                              data-language-en="Added On">
                            تاريخ الإضافة
                        </span>
                        <strong>
                            {{ $project->created_at?->format('Y/m/d') }}
                        </strong>
                    </div>

                    @if ($project->is_featured)
                        <div class="ncp-info-featured">
                            <i class="fa-solid fa-star"></i>
                            <span data-language-ar="ضمن المشاريع المميزة"
                                  data-language-en="Featured Project">
                                ضمن المشاريع المميزة
                            </span>
                        </div>
                    @endif
                </div>
            </aside>

        </div>
    </section>

    {{-- RELATED PROJECTS --}}
    @if ($relatedProjects->isNotEmpty())
        <section class="ncp-related-section">
            <div class="ncp-container">
                <div class="ncp-section-heading">
                    <div>
                        <span class="ncp-section-kicker"
                              data-language-ar="اكتشف المزيد"
                              data-language-en="KEEP EXPLORING">
                            اكتشف المزيد
                        </span>

                        <h2 data-language-ar="مشاريع أخرى"
                            data-language-en="More Projects">
                            مشاريع أخرى
                        </h2>
                    </div>

                    <a href="{{ route('projects.index') }}" class="ncp-view-all-link">
                        <span data-language-ar="جميع المشاريع"
                              data-language-en="All Projects">
                            جميع المشاريع
                        </span>
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                </div>

                <div class="ncp-project-grid">
                    @foreach ($relatedProjects as $relatedProject)
                        <article class="ncp-project-card">
                            <a href="{{ route('projects.show', $relatedProject->slug) }}"
                               class="ncp-project-image">
                                @if ($relatedProject->image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($relatedProject->image) }}"
                                        alt="{{ $relatedProject->title_en }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="ncp-image-placeholder">
                                        <span>NC.</span>
                                        <i class="fa-solid fa-code"></i>
                                    </div>
                                @endif
                                <span class="ncp-image-shade"></span>
                            </a>

                            <div class="ncp-project-card-body">
                                @if ($relatedProject->category)
                                    <span
                                        class="ncp-card-category"
                                        data-language-ar="{{ $relatedProject->category->name_ar }}"
                                        data-language-en="{{ $relatedProject->category->name_en }}">
                                        {{ $relatedProject->category->name_ar }}
                                    </span>
                                @endif

                                <h3>
                                    <a
                                        href="{{ route('projects.show', $relatedProject->slug) }}"
                                        data-project-ar="{{ $relatedProject->title_ar }}"
                                        data-project-en="{{ $relatedProject->title_en }}">
                                        {{ $relatedProject->title_ar }}
                                    </a>
                                </h3>

                                <p
                                    class="ncp-project-excerpt"
                                    data-project-ar="{{ $relatedProject->description_ar }}"
                                    data-project-en="{{ $relatedProject->description_en }}">
                                    {{ \Illuminate\Support\Str::limit($relatedProject->description_ar, 110) }}
                                </p>

                                <div class="ncp-project-card-footer">
                                    <span data-language-ar="عرض المشروع"
                                          data-language-en="View Project">
                                        عرض المشروع
                                    </span>
                                    <i class="fa-solid fa-arrow-left"></i>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- BACK TO COLLECTION --}}
    <section class="ncp-detail-bottom-cta">
        <div class="ncp-container">
            <a href="{{ route('projects.index') }}" class="ncp-primary-button">
                <i class="fa-solid fa-arrow-right"></i>
                <span data-language-ar="العودة إلى معرض المشاريع"
                      data-language-en="Back to Projects Collection">
                    العودة إلى معرض المشاريع
                </span>
            </a>
        </div>
    </section>

</div>
@endsection
