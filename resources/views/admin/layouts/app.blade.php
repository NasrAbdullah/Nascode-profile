<!DOCTYPE html>
<html lang="en" dir="ltr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | NASCODE</title>

    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="app-body">

    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    @include('admin.partials.sidebar')

    <main class="app-main">

        <header class="app-topbar">
            <div class="topbar-left">
                <button
                    id="mobileMenuButton"
                    class="icon-button mobile-menu-button"
                    aria-label="Open navigation"
                    aria-expanded="false"
                >
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="breadcrumb">
                    <span>Workspace</span>
                    <i class="fa-solid fa-chevron-right"></i>
                    <strong>@yield('page-name', 'Overview')</strong>
                </div>
            </div>

            <div class="topbar-actions">
                <a href="{{ url('/') }}" target="_blank" class="topbar-link">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>View Website</span>
                </a>

                <button id="themeButton" class="icon-button" aria-label="Toggle theme">
                    <i class="fa-solid fa-sun"></i>
                </button>

                <div class="topbar-profile">
                    <div class="profile-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>Administrator</span>
                    </div>
                    <div class="profile-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>
            </div>
        </header>

        <div class="app-content">
            @yield('content')
        </div>

        <footer class="app-footer">
            <span>© {{ date('Y') }} NASCODE</span>
            <span>Crafted with purpose.</span>
        </footer>

    </main>

</body>
</html>
