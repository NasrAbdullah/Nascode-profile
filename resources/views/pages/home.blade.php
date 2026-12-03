
@extends('layouts.public')

@section('title', 'NASCODE | Digital Solutions & Software Development')

@section('description', 'NASCODE - Web development, software systems and digital solutions.')

@section('content')

<header class="nc-header">
    <div class="nc-container nc-navbar">

        <a href="#home" class="nc-brand">
            <span class="nc-brand-symbol">N</span>
            <span class="nc-brand-name">NAS<span>CODE</span></span>
        </a>

        <nav class="nc-navigation" id="nc-navigation">
            <a href="#home" data-i18n="nav_home">الرئيسية</a>
            <a href="#about" data-i18n="nav_about">من نحن</a>
            <a href="#services" data-i18n="nav_services">خدماتنا</a>
            <a href="#projects" data-i18n="nav_projects">مشاريعنا</a>
            <a href="#skills" data-i18n="nav_skills">التقنيات</a>
            <a href="#contact" data-i18n="nav_contact">تواصل معنا</a>
        </nav>

        <div class="nc-header-actions">
            <button class="nc-icon-button" id="nc-theme-toggle"
                    type="button" aria-label="Toggle theme">
                <i class="fa-solid fa-sun"></i>
            </button>

            <button class="nc-language-button" id="nc-language-toggle"
                    type="button">
                EN
            </button>

            <button class="nc-menu-button" id="nc-menu-toggle"
                    type="button" aria-label="Open menu"
                    aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

    </div>
</header>

<main>

    <section class="nc-hero" id="home">
        <div class="nc-hero-glow nc-glow-one"></div>
        <div class="nc-hero-glow nc-glow-two"></div>
        <div class="nc-grid-pattern"></div>

        <div class="nc-container nc-hero-content">

            <div class="nc-hero-copy">

                <div class="nc-hero-badge">
                    <span class="nc-status-dot"></span>
                    <span data-i18n="hero_badge">نحو مستقبل رقمي أكثر ذكاءً</span>
                </div>

                <h1>
                    <span data-i18n="hero_title">نحوّل أفكارك إلى</span>
                    <span class="nc-gradient-text"
                          data-i18n="hero_highlight">
                        حلول رقمية استثنائية
                    </span>
                </h1>

                <p class="nc-hero-description"
                   data-i18n="hero_description">
                    نصمم ونطوّر مواقع الويب والأنظمة البرمجية والحلول التقنية
                    التي تجمع بين الإبداع والأداء والجودة.
                </p>

                <div class="nc-hero-actions">
                    <a href="#projects" class="nc-button nc-button-primary">
                        <span data-i18n="hero_primary">اكتشف مشاريعنا</span>
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>

                    <a href="#contact" class="nc-button nc-button-outline">
                        <span data-i18n="hero_secondary">تواصل معنا</span>
                        <i class="fa-regular fa-paper-plane"></i>
                    </a>
                </div>

                <div class="nc-hero-note">
                    <span class="nc-note-line"></span>
                    <span data-i18n="scroll_text">اكتشف المزيد</span>
                </div>

            </div>

            <div class="nc-hero-visual">
                <div class="nc-orbit nc-orbit-outer"></div>
                <div class="nc-orbit nc-orbit-inner"></div>

                <div class="nc-tech-card nc-tech-card-main">
                    <div class="nc-card-top">
                        <span class="nc-card-dot"></span>
                        <span class="nc-card-dot"></span>
                        <span class="nc-card-dot"></span>
                        <span class="nc-card-label">NASCODE / CORE</span>
                    </div>

                    <div class="nc-code-window">
                        <div><span class="nc-code-blue">const</span> <span class="nc-code-cyan">future</span> = {</div>
                        <div class="nc-code-indent">innovation: <span class="nc-code-green">true</span>,</div>
                        <div class="nc-code-indent">creativity: <span class="nc-code-green">true</span>,</div>
                        <div class="nc-code-indent">quality: <span class="nc-code-green">"premium"</span></div>
                        <div>};</div>
                        <br>
                        <div><span class="nc-code-purple">build</span>(future);</div>
                        <div class="nc-code-cursor"></div>
                    </div>

                    <div class="nc-card-footer">
                        <span><i class="fa-solid fa-circle-check"></i> SYSTEM READY</span>
                        <span>v1.0</span>
                    </div>
                </div>

                <div class="nc-floating-icon nc-floating-code">
                    <i class="fa-solid fa-code"></i>
                </div>

                <div class="nc-floating-icon nc-floating-database">
                    <i class="fa-solid fa-database"></i>
                </div>

                <div class="nc-floating-icon nc-floating-rocket">
                    <i class="fa-solid fa-rocket"></i>
                </div>
            </div>

        </div>

        <div class="nc-hero-bottom-line"></div>
    </section>

    {{-- سيتم بناء هذه الأقسام وربطها بقاعدة البيانات في الخطوات القادمة --}}
    <section id="about" class="nc-placeholder-section">
        <div class="nc-container"><span>01 / ABOUT NASCODE</span></div>
    </section>

    <section id="services" class="nc-placeholder-section">
        <div class="nc-container"><span>02 / OUR SERVICES</span></div>
    </section>

    <section id="projects" class="nc-placeholder-section">
        <div class="nc-container"><span>03 / SELECTED PROJECTS</span></div>
    </section>

    <section id="skills" class="nc-placeholder-section">
        <div class="nc-container"><span>04 / TECHNOLOGIES</span></div>
    </section>

    <section id="contact" class="nc-placeholder-section">
        <div class="nc-container"><span>05 / CONTACT</span></div>
    </section>

</main>

<footer class="nc-footer">
    <div class="nc-container">
        <span>NASCODE</span>
        <span>© {{ date('Y') }} NASCODE. All rights reserved.</span>
    </div>
</footer>

@endsection
