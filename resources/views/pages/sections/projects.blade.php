@php
    $featuredProject = $projects->firstWhere('is_featured', true) ?? $projects->first();

    $otherProjects = $projects->reject(function ($project) use ($featuredProject) {
        return $featuredProject && $project->id === $featuredProject->id;
    });

    $projectCount = $projects->count();
@endphp

<section id="projects" class="nc-projects-section">
    <div class="nc-container">

        {{-- Section heading --}}
        <div class="nc-projects-heading">
            <div class="nc-projects-heading-copy">
                <span class="nc-section-eyebrow" data-i18n="projects_eyebrow">
                    03 / أعمالنا المختارة
                </span>

                <h2>
                    <span data-i18n="projects_heading">مشاريع تعكس</span>
                    <span class="nc-projects-gradient" data-i18n="projects_highlight">
                        رؤيتنا التقنية
                    </span>
                </h2>

                <p data-i18n="projects_intro">
                    مجموعة من الأعمال والحلول الرقمية التي نحول بها الأفكار إلى واقع.
                </p>
            </div>

            <div class="nc-projects-total">
                <strong>{{ str_pad((string) $projectCount, 2, '0', STR_PAD_LEFT) }}</strong>
                <span data-i18n="projects_total_label">مشروع منشور</span>
            </div>
        </div>

        {{-- Category filters --}}
        @if($projects->isNotEmpty())
            <div class="nc-projects-toolbar">
                <div class="nc-project-filters" role="group" aria-label="Project categories">
                    <button
                        type="button"
                        class="nc-project-filter is-active"
                        data-project-filter="all"
                        aria-pressed="true"
                        data-i18n="projects_filter_all"
                    >
                        جميع المشاريع
                    </button>

                    @foreach($categories as $category)
                        @if($projects->contains('category_id', $category->id))
                            <button
                                type="button"
                                class="nc-project-filter"
                                data-project-filter="{{ $category->id }}"
                                aria-pressed="false"
                            >
                                <span
                                    data-project-category-ar="{{ $category->name_ar }}"
                                    data-project-category-en="{{ $category->name_en }}"
                                >{{ $category->name_ar }}</span>
                            </button>
                        @endif
                    @endforeach
                </div>

                <span class="nc-projects-counter">
                    <span data-i18n="projects_showing">عرض</span>
                    <strong id="nc-project-visible-count">{{ $projectCount }}</strong>
                    <span data-i18n="projects_of">من</span>
                    <strong>{{ $projectCount }}</strong>
                </span>
            </div>
        @endif

        {{-- Featured project --}}
        @if($featuredProject)
            <article
                class="nc-featured-project nc-project-item"
                data-project-category="{{ $featuredProject->category_id ?? 'uncategorized' }}"
            >
                <div class="nc-featured-visual">
                    @if($featuredProject->image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($featuredProject->image) }}"
                            alt="{{ $featuredProject->title_en }}"
                            loading="lazy"
                        >
                    @else
                        <div class="nc-project-image-placeholder">
                            <i class="fa-solid fa-code"></i>
                            <span>NASCODE / PROJECT</span>
                        </div>
                    @endif

                    <div class="nc-featured-image-overlay"></div>

                    <span class="nc-featured-label">
                        <i class="fa-solid fa-star"></i>
                        <span data-i18n="projects_featured">مشروع مميز</span>
                    </span>

                    <span class="nc-featured-index">01</span>
                </div>

                <div class="nc-featured-content">
                    <div class="nc-project-meta">
                        @if($featuredProject->category)
                            <span
                                class="nc-project-category"
                                data-project-category-ar="{{ $featuredProject->category->name_ar }}"
                                data-project-category-en="{{ $featuredProject->category->name_en }}"
                            >{{ $featuredProject->category->name_ar }}</span>
                        @endif

                        <span
                            class="nc-project-status"
                            data-project-status="{{ $featuredProject->status }}"
                        ></span>
                    </div>

                    <h3
                        data-project-ar="{{ $featuredProject->title_ar }}"
                        data-project-en="{{ $featuredProject->title_en }}"
                    >{{ $featuredProject->title_ar }}</h3>

                    <p
                        class="nc-featured-description"
                        data-project-ar="{{ $featuredProject->description_ar ?? '' }}"
                        data-project-en="{{ $featuredProject->description_en ?? '' }}"
                    >{{ $featuredProject->description_ar ?: $featuredProject->description_en }}</p>

                    @if($featuredProject->skills->isNotEmpty())
                        <div class="nc-project-tech-stack">
                            @foreach($featuredProject->skills as $skill)
                                <span
                                    data-project-skill-ar="{{ $skill->name_ar }}"
                                    data-project-skill-en="{{ $skill->name_en }}"
                                >{{ $skill->name_ar }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="nc-project-actions">
                        @if($featuredProject->live_url)
                            <a
                                href="{{ $featuredProject->live_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="nc-project-live-link"
                            >
                                <span data-i18n="projects_live">معاينة المشروع</span>
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        @endif

                        @if($featuredProject->github_url)
                            <a
                                href="{{ $featuredProject->github_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="nc-project-github-link"
                                aria-label="GitHub repository"
                            >
                                <i class="fa-brands fa-github"></i>
                                <span data-i18n="projects_source">الكود المصدري</span>
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @endif

        {{-- Other projects --}}
        @if($otherProjects->isNotEmpty())
            <div class="nc-projects-grid" id="nc-projects-grid">
                @foreach($otherProjects as $index => $project)
                    <article
                        class="nc-project-card nc-project-item"
                        data-project-category="{{ $project->category_id ?? 'uncategorized' }}"
                    >
                        <div class="nc-project-card-visual">
                            @if($project->image)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image) }}"
                                    alt="{{ $project->title_en }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="nc-project-image-placeholder">
                                    <i class="fa-solid fa-laptop-code"></i>
                                    <span>NASCODE / PROJECT</span>
                                </div>
                            @endif

                            <div class="nc-project-card-overlay"></div>

                            <span class="nc-project-card-number">
                                {{ str_pad((string) ($index + 2), 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <div class="nc-project-quick-links">
                                @if($project->live_url)
                                    <a
                                        href="{{ $project->live_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Live preview"
                                    >
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                @endif

                                @if($project->github_url)
                                    <a
                                        href="{{ $project->github_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="GitHub repository"
                                    >
                                        <i class="fa-brands fa-github"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="nc-project-card-content">
                            <div class="nc-project-card-meta">
                                @if($project->category)
                                    <span
                                        data-project-category-ar="{{ $project->category->name_ar }}"
                                        data-project-category-en="{{ $project->category->name_en }}"
                                    >{{ $project->category->name_ar }}</span>
                                @endif

                                <span
                                    class="nc-project-status"
                                    data-project-status="{{ $project->status }}"
                                ></span>
                            </div>

                            <h3
                                data-project-ar="{{ $project->title_ar }}"
                                data-project-en="{{ $project->title_en }}"
                            >{{ $project->title_ar }}</h3>

                            <p
                                data-project-ar="{{ $project->description_ar ?? '' }}"
                                data-project-en="{{ $project->description_en ?? '' }}"
                            >{{ $project->description_ar ?: $project->description_en }}</p>

                            @if($project->skills->isNotEmpty())
                                <div class="nc-project-tech-stack">
                                    @foreach($project->skills->take(4) as $skill)
                                        <span
                                            data-project-skill-ar="{{ $skill->name_ar }}"
                                            data-project-skill-en="{{ $skill->name_en }}"
                                        >{{ $skill->name_ar }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{-- Empty state --}}
        @if($projects->isEmpty())
            <div class="nc-projects-empty">
                <div class="nc-projects-empty-icon">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <h3 data-i18n="projects_empty_title">المشاريع قيد التجهيز</h3>
                <p data-i18n="projects_empty_description">
                    نعمل على تجهيز معرض أعمالنا. ترقبوا مشاريعنا القادمة.
                </p>
            </div>
        @else
            <div class="nc-projects-bottom">
                <span data-i18n="projects_bottom_note">
                    كل مشروع هو خطوة جديدة نحو الابتكار.
                </span>
                <a href="#contact">
                    <span data-i18n="projects_contact">هل لديك فكرة؟ لنتحدث</span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>
        @endif

    </div>
</section>