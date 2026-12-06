<header class="nc-header">
    <div class="nc-container nc-navbar">

        <a href="{{ route('home') }}#home"
           class="nc-brand"
           aria-label="NASCODE - Home">

            <img
                src="{{ asset('assets/brand/nascode-logo-transparent.png') }}"
                alt="NASCODE"
                class="nc-brand-logo"
                width="180"
                height="48"
            >
        </a>

        <nav class="nc-navigation"
             id="nc-navigation"
             aria-label="Main navigation">

            <a href="{{ route('home') }}#home"
               data-i18n-link
               @if(request()->routeIs('home')) aria-current="page" @endif>
                <i class="fa-solid fa-house" aria-hidden="true"></i>
                <span data-i18n="nav_home">الرئيسية</span>
            </a>

            <a href="{{ route('home') }}#about" data-i18n-link>
                <i class="fa-solid fa-user" aria-hidden="true"></i>
                <span data-i18n="nav_about">من نحن</span>
            </a>

            <a href="{{ route('home') }}#services" data-i18n-link>
                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                <span data-i18n="nav_services">خدماتنا</span>
            </a>

            <a href="{{ route('projects.index') }}"
                data-i18n-link
                @if(request()->routeIs('projects.*')) aria-current="page" @endif>
                <i class="fa-solid fa-diagram-project" aria-hidden="true"></i>
                <span data-i18n="nav_projects">مشاريعنا</span>
            </a>

            <a href="{{ route('skills.index') }}"
               data-i18n-link
               @if(request()->routeIs('skills.*')) aria-current="page" @endif>
                <i class="fa-solid fa-code" aria-hidden="true"></i>
                <span data-i18n="nav_skills">التقنيات</span>
            </a>

            <a href="{{ route('contact') }}"
               data-i18n-link
               @if(request()->routeIs('contact')) aria-current="page" @endif>
                <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                <span data-i18n="nav_contact">تواصل معنا</span>
            </a>

        </nav>

        <div class="nc-header-actions">

            <button class="nc-icon-button"
                    id="nc-theme-toggle"
                    type="button"
                    aria-label="Toggle theme">
                <i class="fa-solid fa-sun" aria-hidden="true"></i>
            </button>

            <button class="nc-language-button"
                    id="nc-language-toggle"
                    type="button"
                    aria-label="Switch language">
                EN
            </button>

            <button class="nc-menu-button"
                    id="nc-menu-toggle"
                    type="button"
                    aria-label="Open menu"
                    aria-controls="nc-navigation"
                    aria-expanded="false">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </button>

        </div>

    </div>
</header>