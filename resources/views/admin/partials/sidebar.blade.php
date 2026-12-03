<aside id="sidebar" class="app-sidebar">

    <div class="sidebar-brand">
        <a href="{{ url('/admin/dashboard') }}" class="brand-link">
            <div class="brand-mark">N</div>
            <div class="brand-text">
                <strong>NASCODE</strong>
                <span>CONTROL CENTER</span>
            </div>
        </a>

        <button id="closeSidebar" class="icon-button sidebar-close" aria-label="Close navigation">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="sidebar-workspace">
        <div class="workspace-avatar">N</div>
        <div class="workspace-info">
            <strong>Personal Workspace</strong>
            <span>Administrator account</span>
        </div>
        <i class="fa-solid fa-chevron-down workspace-chevron"></i>
    </div>

    <div class="sidebar-section-label">MAIN MENU</div>

    <nav class="sidebar-navigation">

        <a href="{{ url('/admin/dashboard') }}"
           class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i>            <span>Dashboard</span>
            <span class="active-indicator"></span>
        </a>

        <a href="{{ route('admin.projects.index') }}"
           class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            <i class="fa-solid fa-folder-open"></i>
            <span>Projects</span>
            <span class="active-indicator"></span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="fa-solid fa-layer-group"></i>
            <span>Categories</span>
            <span class="active-indicator"></span>
        </a>

        <a href="{{ route('admin.skills.index') }}"
           class="nav-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
            <i class="fa-solid fa-code"></i>
            <span>Skills</span>
            <span class="active-indicator"></span>
        </a>

        <a href="{{ route('admin.services.index') }}"
           class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="fa-solid fa-briefcase"></i>
            <span>Services</span>
            <span class="active-indicator"></span>
        </a>

        <div class="sidebar-section-label secondary-label">COMMUNICATION</div>

        <a href="{{ route('admin.messages.index') }}"
           class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
            <i class="fa-regular fa-envelope"></i>
            <span>Messages</span>
            @php($sidebarUnreadMessages = \App\Models\Message::where('is_read', false)->count())
            @if($sidebarUnreadMessages > 0)
                <span class="nav-count">{{ $sidebarUnreadMessages }}</span>
            @endif
            <span class="active-indicator"></span>
        </a>

        <a href="{{ route('admin.social-links.index') }}"
           class="nav-link {{ request()->routeIs('admin.social-links.*') ? 'active' : '' }}">
            <i class="fa-solid fa-share-nodes"></i>
            <span>Social Links</span>
            <span class="active-indicator"></span>
        </a>

        <div class="sidebar-section-label secondary-label">PREFERENCES</div>

        <a href="{{ route('admin.settings.index') }}"
           class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="fa-solid fa-sliders"></i>
            <span>Site Settings</span>
            <span class="active-indicator"></span>
        </a>

    </nav>

    <div class="sidebar-bottom">

        <div class="sidebar-help">
            <div class="help-icon">
                <i class="fa-regular fa-lightbulb"></i>
            </div>
            <div>
                <strong>Need assistance?</strong>
                <span>NASCODE workspace</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Sign out</span>
            </button>
        </form>

        <div class="sidebar-version">
            <span class="status-dot"></span>
            System operational
            <span class="version-number">v1.0</span>
        </div>

    </div>

</aside>

