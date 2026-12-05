
<header class="nc-header">
    <div class="nc-container nc-navbar">

        <a href="{{ route('home') }}#home" class="nc-brand">
            <span class="nc-brand-symbol">N</span>
            <span class="nc-brand-name">NAS<span>CODE</span></span>
        </a>

        <nav class="nc-navigation" id="nc-navigation">
            <a href="{{ route('home') }}#home" data-i18n="nav_home">
                الرئيسية
            </a>

            <a href="{{ route('home') }}#about" data-i18n="nav_about">
                من نحن
            </a>

            <a href="{{ route('home') }}#services" data-i18n="nav_services">
                خدماتنا
            </a>

            <a href="{{ route('home') }}#projects" data-i18n="nav_projects">
                مشاريعنا
            </a>

            <a href="{{ route('skills.index') }}"
               data-i18n="nav_skills"
               @if(request()->routeIs('skills.*')) aria-current="page" @endif>
                التقنيات
            </a>

            <a href="{{ route('home') }}#contact" data-i18n="nav_contact">
                تواصل معنا
            </a>
        </nav>

        <div class="nc-header-actions">

            <button class="nc-icon-button"
                    id="nc-theme-toggle"
                    type="button"
                    aria-label="Toggle theme">
                <i class="fa-solid fa-sun"></i>
            </button>

            <button class="nc-language-button"
                    id="nc-language-toggle"
                    type="button">
                EN
            </button>

            <button class="nc-menu-button"
                    id="nc-menu-toggle"
                    type="button"
                    aria-label="Open menu"
                    aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>

    </div>
</header>
