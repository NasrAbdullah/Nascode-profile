<footer class="nc-footer">
    <div class="nc-container">

        <div class="nc-footer-grid">

            <div class="nc-footer-brand">

                <a href="{{ route('home') }}#home" class="nc-footer-logo">
                    <img
                        src="{{ asset('assets/brand/nascode-logo-transparent.png') }}"
                        alt="NASCODE"
                        width="180"
                        height="48"
                        loading="lazy"
                    >
                </a>

                <p data-i18n="footer_tagline">
                    نبني حلولاً رقمية تجمع بين الإبداع والجودة والتقنية.
                </p>

            </div>

            <div class="nc-footer-column">

                <h3 data-i18n="footer_navigation">روابط سريعة</h3>

                <ul class="nc-footer-links">
                    <li>
                        <a href="{{ route('home') }}#home" data-i18n="footer_home">
                            الرئيسية
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('home') }}#projects" data-i18n="footer_projects">
                            المشاريع
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('skills.index') }}" data-i18n="footer_skills">
                            التقنيات
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('contact') }}" data-i18n="footer_contact">
                            تواصل معنا
                        </a>
                    </li>
                </ul>

            </div>

            <div class="nc-footer-column">

                <h3 data-i18n="footer_social">تابعنا</h3>

                <div class="nc-footer-socials">

                    @forelse($footerSocialLinks as $socialLink)
                        @if(preg_match('/^https?:\/\//i', $socialLink->url))
                            <a
                                href="{{ $socialLink->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="{{ $socialLink->platform }}"
                                title="{{ $socialLink->platform }}"
                            >
                                <i class="{{ $socialLink->icon ?: 'fa-solid fa-link' }}" aria-hidden="true"></i>
                            </a>
                        @endif
                    @empty
                        <span class="nc-footer-empty">
                            NASCODE
                        </span>
                    @endforelse

                </div>

            </div>

        </div>

        <div class="nc-footer-bottom">

            <span>
                © {{ date('Y') }} NASRCODE.
                <span data-i18n="footer_rights">جميع الحقوق محفوظة.</span>
            </span>

            <span class="nc-footer-credit">
                NASRCODE <span aria-hidden="true">•</span> Digital Solutions
            </span>

        </div>

    </div>
</footer>
