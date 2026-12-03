@extends('admin.layouts.app')

@section('title', 'Services')
@section('page-name', 'Services')

@section('content')
<div class="services-page">

    @if(session('success'))
        <div class="services-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
            <button type="button" onclick="this.parentElement.remove()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <section class="services-hero">
        <div class="services-hero-glow"></div>
        <div class="services-hero-content">
            <div class="services-eyebrow"><span></span> NASCODE / WHAT WE DO</div>
            <h1>Our <span>Services.</span></h1>
            <p>Show the world what you do best. Build, organize, and manage the services that define your expertise.</p>
            <div class="services-hero-tags">
                <span><i class="fa-solid fa-wand-magic-sparkles"></i> Your expertise</span>
                <span><i class="fa-solid fa-layer-group"></i> Your offerings</span>
            </div>
        </div>
        <div class="services-hero-art">
            <div class="services-orbit orbit-one"></div>
            <div class="services-orbit orbit-two"></div>
            <div class="services-main-icon"><i class="fa-solid fa-shapes"></i></div>
            <span class="services-art-tag tag-one">CREATE</span>
            <span class="services-art-tag tag-two">DELIVER</span>
        </div>
    </section>

    <div class="services-heading-row">
        <div>
            <div class="services-kicker">OVERVIEW</div>
            <h2>Service workspace</h2>
            <p>Everything you offer, beautifully organized in one place.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="services-primary-button">
            <i class="fa-solid fa-plus"></i> Add New Service
        </a>
    </div>

    <div class="services-stats">
        <div class="service-stat-card">
            <div class="service-stat-icon"><i class="fa-solid fa-shapes"></i></div>
            <div><span>Total Services</span><strong>{{ $stats['total'] }}</strong><small>All offerings</small></div>
        </div>
        <div class="service-stat-card">
            <div class="service-stat-icon"><i class="fa-solid fa-circle-check"></i></div>
            <div><span>Active Services</span><strong>{{ $stats['active'] }}</strong><small>Currently enabled</small></div>
        </div>
        <div class="service-stat-card">
            <div class="service-stat-icon"><i class="fa-solid fa-circle-pause"></i></div>
            <div><span>Inactive Services</span><strong>{{ $stats['inactive'] }}</strong><small>Currently hidden</small></div>
        </div>
    </div>

    <section class="services-library">
        <div class="services-library-heading">
            <div>
                <div class="services-kicker">YOUR EXPERTISE</div>
                <h2>All services <span>{{ $services->total() }}</span></h2>
            </div>
            <div class="services-live"><span></span> LIVE DATABASE</div>
        </div>

        <form method="GET" action="{{ route('admin.services.index') }}" class="services-toolbar">
            <div class="services-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search services...">
            </div>
            <select name="status">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="services-filter-button"><i class="fa-solid fa-sliders"></i> Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.services.index') }}" class="services-clear">Clear</a>
            @endif
        </form>

        @if($services->count())
            <div class="services-grid">
                @foreach($services as $service)
                    <article class="service-card">
                        <div class="service-card-top">
                            <div class="service-icon-box">
                                <i class="{{ $service->icon ?: 'fa-solid fa-code' }}"></i>
                            </div>
                            <span class="service-status {{ $service->is_active ? 'active' : 'inactive' }}">
                                <span></span>{{ $service->is_active ? 'ACTIVE' : 'INACTIVE' }}
                            </span>
                        </div>

                        <div class="service-card-content">
                            <div class="service-card-label">SERVICE #{{ str_pad($service->id, 3, '0', STR_PAD_LEFT) }}</div>
                            <h3>{{ $service->title_en }}</h3>
                            <p class="service-ar-title" dir="rtl">{{ $service->title_ar }}</p>

                            <p class="service-description">
                                {{ \Illuminate\Support\Str::limit($service->description_en ?: $service->description_ar ?: 'No description added yet.', 125) }}
                            </p>
                        </div>

                        <div class="service-card-order">
                            <i class="fa-solid fa-arrow-down-1-9"></i>
                            <span>Display order</span>
                            <strong>{{ $service->sort_order }}</strong>
                        </div>

                        <div class="service-card-footer">
                            <span><i class="fa-solid fa-fingerprint"></i> ID: {{ $service->id }}</span>
                            <div class="service-actions">
                                <a href="{{ route('admin.services.edit', $service) }}" title="Edit service">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this service? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete service"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="services-pagination">{{ $services->links() }}</div>
        @else
            <div class="services-empty">
                <div><i class="fa-solid fa-shapes"></i></div>
                <h3>No services yet</h3>
                <p>Your services deserve a beautiful presentation. Add your first one now.</p>
                <a href="{{ route('admin.services.create') }}" class="services-primary-button">
                    <i class="fa-solid fa-plus"></i> Create Your First Service
                </a>
            </div>
        @endif
    </section>
</div>
@endsection