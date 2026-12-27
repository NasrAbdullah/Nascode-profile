@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-name', 'Overview')

@section('content')

<div class="nc-dashboard">

    {{-- Page heading --}}
    <header class="nc-page-heading">
        <div>
            <div class="nc-eyebrow">
                <span class="nc-eyebrow-dot"></span>
                NASCODE WORKSPACE
            </div>

            <h1>Good to see you, <span>{{ auth()->user()->name }}</span>.</h1>
            <p>Your command center for everything you're building.</p>
        </div>

        <div class="nc-date-card">
            <div class="nc-date-icon">
                <i class="fa-regular fa-calendar"></i>
            </div>
            <div>
                <span>Today</span>
                <strong>{{ now()->format('M d, Y') }}</strong>
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="nc-hero">
        <div class="nc-hero-content">
            <div class="nc-hero-badge">
                <span class="nc-live-dot"></span>
                NASCODE CONTROL CENTER
            </div>

            <h2>
                Think bigger.<br>
                Build <span>something remarkable.</span>
            </h2>

            <p>
                Your ideas, projects, and digital presence — all in one place.
                Keep creating. Keep moving forward.
            </p>

            <div class="nc-hero-actions">
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="nc-primary-button">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    Explore Website
                </a>

                <a href="#nc-projects" class="nc-secondary-button">
                    <i class="fa-solid fa-folder-open"></i>
                    Your Projects
                </a>
            </div>

            <div class="nc-hero-footer">
                <span><i class="fa-solid fa-shield-halved"></i> Secure workspace</span>
                <span><i class="fa-solid fa-bolt"></i> Ready to create</span>
            </div>
        </div>

        <div class="nc-hero-art" aria-hidden="true">
            <div class="nc-orbit nc-orbit-one"></div>
            <div class="nc-orbit nc-orbit-two"></div>
            <div class="nc-orbit nc-orbit-three"></div>
            <div class="nc-hero-logo">N<span>.</span></div>
            <div class="nc-art-star nc-star-one">✦</div>
            <div class="nc-art-star nc-star-two">✧</div>
            <div class="nc-art-caption">CREATE YOUR<br>OWN LEGACY</div>
        </div>
    </section>

    {{-- Statistics heading --}}
    <div class="nc-section-heading">
        <div>
            <div class="nc-section-kicker">YOUR NUMBERS</div>
            <h2>Workspace overview</h2>
            <p>A snapshot of your portfolio activity.</p>
        </div>

        <div class="nc-live-label">
            <span></span>
            Database connected
        </div>
    </div>

    @php
        $cards = [
            [
                'key' => 'projects',
                'label' => 'Total Projects',
                'icon' => 'fa-folder-open',
                'description' => 'Across your portfolio',
                'number' => '01',
            ],
            [
                'key' => 'published_projects',
                'label' => 'Published',
                'icon' => 'fa-globe',
                'description' => 'Visible to visitors',
                'number' => '02',
            ],
            [
                'key' => 'skills',
                'label' => 'Technical Skills',
                'icon' => 'fa-code',
                'description' => 'Your technical stack',
                'number' => '03',
            ],
            [
                'key' => 'services',
                'label' => 'Services',
                'icon' => 'fa-briefcase',
                'description' => 'What you offer',
                'number' => '04',
            ],
            [
                'key' => 'messages',
                'label' => 'Messages',
                'icon' => 'fa-envelope',
                'description' => 'Visitor inquiries',
                'number' => '05',
            ],
            [
                'key' => 'categories',
                'label' => 'Categories',
                'icon' => 'fa-layer-group',
                'description' => 'Project organization',
                'number' => '06',
            ],
        ];
    @endphp

    {{-- Statistics --}}
    <section class="nc-stats-grid">
        @foreach($cards as $card)
            <article class="nc-stat-card">
                <div class="nc-stat-top">
                    <div class="nc-stat-icon">
                        <i class="fa-solid {{ $card['icon'] }}"></i>
                    </div>
                    <span class="nc-stat-number">{{ $card['number'] }}</span>
                </div>

                <div class="nc-stat-value">
                    {{ number_format($stats[$card['key']] ?? 0) }}
                </div>

                <div class="nc-stat-label">{{ $card['label'] }}</div>
                <div class="nc-stat-description">{{ $card['description'] }}</div>

                <div class="nc-stat-bottom">
                    <span>Portfolio data</span>
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </div>
            </article>
        @endforeach
    </section>

    {{-- Activity section --}}
    <div class="nc-section-heading nc-activity-heading">
        <div>
            <div class="nc-section-kicker">RECENT ACTIVITY</div>
            <h2>What's happening</h2>
            <p>Keep an eye on your latest portfolio updates.</p>
        </div>
        <div class="nc-activity-icon">
            <i class="fa-solid fa-chart-line"></i>
        </div>
    </div>

    <div class="nc-content-grid">

        {{-- Projects --}}
        <section class="nc-panel" id="nc-projects">
            <div class="nc-panel-heading">
                <div class="nc-panel-title">
                    <div class="nc-panel-icon">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                    <div>
                        <span>YOUR PORTFOLIO</span>
                        <h3>Recent projects</h3>
                    </div>
                </div>

                <span class="nc-panel-count">
                    {{ $recentProjects->count() }} items
                </span>
            </div>

            <div class="nc-panel-body">
                @forelse($recentProjects as $project)
                    <article class="nc-project-row">
                        <div class="nc-project-image">
                            @if($project->image)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($project->image) }}"
                                    alt="{{ $project->title_en ?? $project->title_ar }}"
                                    loading="lazy"
                                >
                            @else
                                <i class="fa-solid fa-code"></i>
                            @endif
                        </div>

                        <div class="nc-project-info">
                            <strong>{{ $project->title_en ?: $project->title_ar }}</strong>
                            <span>
                                {{ $project->category?->name_en ?: $project->category?->name_ar ?: 'Uncategorized' }}
                            </span>
                        </div>

                        <div class="nc-project-meta">
                            @if($project->is_published)
                                <span class="nc-status published">
                                    <span></span> Published
                                </span>
                            @else
                                <span class="nc-status draft">
                                    <span></span> Draft
                                </span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="nc-empty-state">
                        <div class="nc-empty-icon">
                            <i class="fa-regular fa-folder-open"></i>
                        </div>
                        <strong>No projects yet</strong>
                        <p>Your creative work will appear here once you add projects.</p>
                    </div>
                @endforelse
            </div>

            <div class="nc-panel-footer">
                <span><i class="fa-solid fa-circle-info"></i> Your latest portfolio entries</span>
            </div>
        </section>

        {{-- Messages --}}
        <section class="nc-panel" id="nc-messages">
            <div class="nc-panel-heading">
                <div class="nc-panel-title">
                    <div class="nc-panel-icon">
                        <i class="fa-solid fa-inbox"></i>
                    </div>
                    <div>
                        <span>COMMUNICATION</span>
                        <h3>Recent messages</h3>
                    </div>
                </div>

                <span class="nc-unread-count">
                    {{ number_format($stats['unread_messages'] ?? 0) }} unread
                </span>
            </div>

            <div class="nc-panel-body">
                @forelse($recentMessages as $message)
                    <article class="nc-message-row">
                        <div class="nc-message-avatar">
                            {{ strtoupper(substr($message->name, 0, 1)) }}
                        </div>

                        <div class="nc-message-info">
                            <div class="nc-message-name">
                                <strong>{{ $message->name }}</strong>

                                @if(!$message->is_read)
                                    <span class="nc-message-unread">NEW</span>
                                @endif
                            </div>

                            <p>
                                {{ $message->subject ?: \Illuminate\Support\Str::limit($message->message, 48) }}
                            </p>

                            <small>
                                <i class="fa-regular fa-clock"></i>
                                {{ $message->created_at?->diffForHumans() }}
                            </small>
                        </div>
                    </article>
                @empty
                    <div class="nc-empty-state">
                        <div class="nc-empty-icon">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <strong>Your inbox is quiet</strong>
                        <p>New messages from visitors will appear here.</p>
                    </div>
                @endforelse
            </div>

            <div class="nc-panel-footer">
                <span><i class="fa-solid fa-shield-halved"></i> Private administrator inbox</span>
            </div>
        </section>

    </div>

    {{-- Bottom security panel --}}
    <section class="nc-security-panel">
        <div class="nc-security-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <div class="nc-security-content">
            <strong>Your workspace is protected</strong>
            <p>Administrator-only access is enabled for your NASCODE control center.</p>
        </div>

        <div class="nc-security-status">
            <span></span>
            Secure
        </div>
    </section>

    <footer class="nc-dashboard-footer">
        <span>NASCODE CONTROL CENTER</span>
        <span>Designed to build something remarkable <b>✦</b></span>
    </footer>

</div>

@endsection