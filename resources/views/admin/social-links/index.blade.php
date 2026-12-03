@extends('admin.layouts.app')

@section('title', 'Social Links')
@section('page-name', 'Social Links')

@section('content')
<div class="social-page">

    @if(session('success'))
        <div class="social-alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
            <button type="button" onclick="this.parentElement.remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    <section class="social-hero">
        <div class="social-hero-content">
            <div class="social-eyebrow">
                <span></span> NASCODE / DIGITAL IDENTITY
            </div>

            <h1>Social <span>Universe.</span></h1>

            <p>
                One identity. Multiple connections.
                Manage your digital presence and keep your world connected.
            </p>

            <div class="social-hero-footer">
                <span><i class="fa-solid fa-share-nodes"></i> Your social network</span>
                <span><i class="fa-solid fa-wand-magic-sparkles"></i> Manage your presence</span>
            </div>
        </div>

        <div class="social-visual">
            <div class="social-visual-ring ring-a"></div>
            <div class="social-visual-ring ring-b"></div>
            <div class="social-visual-center">
                <i class="fa-solid fa-share-nodes"></i>
            </div>
            <div class="social-orbit orbit-a"><i class="fa-brands fa-github"></i></div>
            <div class="social-orbit orbit-b"><i class="fa-brands fa-linkedin-in"></i></div>
            <div class="social-orbit orbit-c"><i class="fa-brands fa-instagram"></i></div>
        </div>
    </section>

    <div class="social-heading-row">
        <div>
            <div class="social-kicker">YOUR DIGITAL NETWORK</div>
            <h2>Social overview</h2>
            <p>Manage every connection from one place.</p>
        </div>

        <a href="{{ route('admin.social-links.create') }}" class="social-add-button">
            <i class="fa-solid fa-plus"></i>
            Add new platform
        </a>
    </div>

    <div class="social-stats">
        <div class="social-stat">
            <div class="social-stat-icon"><i class="fa-solid fa-share-nodes"></i></div>
            <div>
                <span>Total platforms</span>
                <strong>{{ number_format($stats['total']) }}</strong>
                <small>All saved connections</small>
            </div>
        </div>

        <div class="social-stat active-stat">
            <div class="social-stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <span>Active platforms</span>
                <strong>{{ number_format($stats['active']) }}</strong>
                <small>Visible on your website</small>
            </div>
        </div>

        <div class="social-stat">
            <div class="social-stat-icon"><i class="fa-solid fa-eye-slash"></i></div>
            <div>
                <span>Hidden platforms</span>
                <strong>{{ number_format($stats['inactive']) }}</strong>
                <small>Currently not displayed</small>
            </div>
        </div>
    </div>

    <section class="social-library">
        <div class="social-library-heading">
            <div>
                <div class="social-kicker">CONNECTION MANAGEMENT</div>
                <h2>Your platforms <span>{{ $links->total() }}</span></h2>
                <p>Organize, customize and control your social links.</p>
            </div>

            <div class="social-library-tag">
                <i class="fa-solid fa-layer-group"></i> SOCIAL LIBRARY
            </div>
        </div>

        <form method="GET" action="{{ route('admin.social-links.index') }}" class="social-toolbar">
            <div class="social-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search platforms or URLs..."
                >
            </div>

            <select name="status">
                <option value="">All platforms</option>
                <option value="active" @selected(request('status') === 'active')>Active only</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Hidden only</option>
            </select>

            <button type="submit" class="social-filter-button">
                <i class="fa-solid fa-sliders"></i> Filter
            </button>

            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.social-links.index') }}" class="social-clear-button">Clear</a>
            @endif
        </form>

        @if($links->count())
            <div class="social-grid">
                @foreach($links as $link)
                    <article class="social-card {{ !$link->is_active ? 'social-card-inactive' : '' }}">
                        <div class="social-card-top">
                            <div class="social-platform-icon">
                                <i class="{{ $link->icon ?: 'fa-solid fa-share-nodes' }}"></i>
                            </div>

                            <span class="social-status {{ $link->is_active ? 'status-active' : 'status-inactive' }}">
                                <span></span>
                                {{ $link->is_active ? 'ACTIVE' : 'HIDDEN' }}
                            </span>
                        </div>

                        <div class="social-card-content">
                            <h3>{{ $link->platform }}</h3>
                            <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="social-url">
                                {{ \Illuminate\Support\Str::limit($link->url, 42) }}
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>

                        <div class="social-card-bottom">
                            <div class="social-order">
                                <i class="fa-solid fa-arrow-down-1-9"></i>
                                Order: {{ $link->sort_order }}
                            </div>

                            <div class="social-actions">
                                <a href="{{ route('admin.social-links.edit', $link) }}" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form method="POST" action="{{ route('admin.social-links.toggle-status', $link) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="{{ $link->is_active ? 'Hide platform' : 'Activate platform' }}">
                                        <i class="fa-solid {{ $link->is_active ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    </button>
                                </form>

                                <form method="POST"
                                      action="{{ route('admin.social-links.destroy', $link) }}"
                                      onsubmit="return confirm('Permanently delete this social link?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="social-delete-action" title="Delete">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="social-pagination">{{ $links->links() }}</div>
        @else
            <div class="social-empty">
                <div class="social-empty-icon"><i class="fa-solid fa-share-nodes"></i></div>
                <h3>No social links yet</h3>
                <p>Your digital network starts here. Add your first social platform and build your presence.</p>
                <a href="{{ route('admin.social-links.create') }}" class="social-add-button">
                    <i class="fa-solid fa-plus"></i> Add your first platform
                </a>
            </div>
        @endif
    </section>

</div>
@endsection