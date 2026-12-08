<section class="nc-hero" id="home">

    {{-- Background Effects --}}
    <div class="nc-grid-pattern"></div>
    <div class="nc-hero-glow nc-glow-one"></div>
    <div class="nc-hero-glow nc-glow-two"></div>

    <div class="nc-container">

        <div class="nc-hero-content">

            {{-- TEXT CONTENT --}}
            <div class="nc-hero-copy">

                <div class="nc-hero-badge">
                    <span class="nc-status-dot"></span>
                    <span data-i18n="hero_badge"></span>
                </div>

                <h1>
                    <span data-i18n="hero_title"></span>
                    <span class="nc-gradient-text" data-i18n="hero_highlight"></span>
                </h1>

                <p class="nc-hero-description" data-i18n="hero_description"></p>

                <div class="nc-hero-actions">

                    <a href="#projects" class="nc-button nc-button-primary">
                        <span data-i18n="hero_primary"></span>
                        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                    </a>

                    <a href="#contact" class="nc-button nc-button-outline">
                        <span data-i18n="hero_secondary"></span>
                        <i class="fa-regular fa-paper-plane" aria-hidden="true"></i>
                    </a>

                </div>

                <div class="nc-hero-note">
                    <span class="nc-note-line"></span>
                    <span data-i18n="hero_note"></span>
                </div>

            </div>

            {{-- NASCODE BRAND VISUAL --}}
            <div class="nc-hero-visual">

                {{-- Light Orbits --}}
                <div class="nc-orbit nc-orbit-outer"></div>
                <div class="nc-orbit nc-orbit-inner"></div>

                {{-- Floating Icons --}}
                <div class="nc-floating-icon nc-floating-code" aria-hidden="true">
                    <i class="fa-solid fa-code"></i>
                </div>

                <div class="nc-floating-icon nc-floating-rocket" aria-hidden="true">
                    <i class="fa-solid fa-rocket"></i>
                </div>

                <div class="nc-floating-icon nc-floating-database" aria-hidden="true">
                    <i class="fa-solid fa-database"></i>
                </div>

                {{-- Main Brand Logo --}}
                <div class="nc-brand-stage">
                    <div class="nc-brand-glow"></div>

                    <img
                        src="{{ asset('assets/brand/nascode-logo-transparent.png') }}"
                        alt="NASCODE"
                        class="nc-brand-logo"
                        width="500"
                        height="500"
                        fetchpriority="high"
                        decoding="async"
                    >
                </div>

            </div>

        </div>

    </div>

    <div class="nc-hero-bottom-line"></div>

</section>