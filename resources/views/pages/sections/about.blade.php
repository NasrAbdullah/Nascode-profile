
<section class="nc-about-section" id="about">
    <div class="nc-container">

        <!-- Section Heading -->
        <div class="nc-about-heading">
            <div class="nc-about-eyebrow">
                <span class="nc-about-eyebrow-line"></span>
                <span data-i18n="about_eyebrow">01 / من نحن</span>
            </div>

            <h2>
                <span data-i18n="about_heading">التقنية تبدأ بفكرة،</span>
                <span class="nc-gradient-text" data-i18n="about_highlight">
                    والتميّز يصنع الفرق.
                </span>
            </h2>

            <p data-i18n="about_intro">
                نتعامل مع التقنية باعتبارها وسيلة لبناء حلول عملية تصنع قيمة حقيقية.
            </p>
        </div>

        <!-- Main About Layout -->
        <div class="nc-about-layout">

            <!-- Founder Portrait -->
            <div class="nc-about-portrait">

                <div class="nc-about-photo-frame">

                    @if (file_exists(public_path('images/nasr-profile.jpg')))
                        <img
                            src="{{ asset('images/nasr-profile.jpg') }}"
                            alt="Nasr Abdullah - Founder of NASCODE"
                            class="nc-about-photo"
                            loading="lazy"
                        >
                    @else
                        <div class="nc-about-photo-placeholder">
                            <i class="fa-regular fa-image"></i>
                            <span>YOUR PHOTO</span>
                            <small>NASCODE / FOUNDER</small>
                        </div>
                    @endif

                    <div class="nc-about-photo-overlay"></div>

                    <div class="nc-about-photo-index">
                        <span>01</span>
                        <span>NASCODE</span>
                    </div>
                </div>

                <div class="nc-about-photo-caption">
                    <span class="nc-about-caption-dot"></span>
                    <span data-i18n="about_founder">المؤسس والمطور</span>
                </div>

            </div>

            <!-- Founder Information -->
            <div class="nc-about-content">

                <div class="nc-about-identity">

                    <span class="nc-about-label">
                        <i class="fa-solid fa-terminal"></i>
                        <span data-i18n="about_founder">المؤسس والمطور</span>
                    </span>

                    <h3
                        data-about-ar="{{ $settings['owner_name'] ?? 'نصر عبدالله' }}"
                        data-about-en="Nasr Abdullah"
                    >{{ $settings['owner_name'] ?? 'نصر عبدالله' }}</h3>

                    <p
                        class="nc-about-role"
                        data-about-ar="{{ $settings['owner_title'] ?? 'مؤسس NASCODE ومطور برمجيات' }}"
                        data-about-en="Founder of NASCODE | Software Developer"
                    >{{ $settings['owner_title'] ?? 'مؤسس NASCODE ومطور برمجيات' }}</p>

                </div>

                <div class="nc-about-divider"></div>

                <div class="nc-about-story">

                    <div class="nc-about-story-heading">
                        <span class="nc-about-story-line"></span>
                        <span data-i18n="about_story_label">قصتي ورؤيتي</span>
                    </div>

                    <p
                        class="nc-about-bio"
                        data-about-ar="{{ $settings['owner_bio'] ?? 'أهتم ببناء وتطوير الحلول التقنية التي تقدم قيمة حقيقية.' }}"
                        data-about-en="I am the founder of NASCODE and a software developer passionate about building technology solutions. I work on web applications, administrative systems, and databases, transforming ideas into practical digital products focused on quality, performance, and usability. I believe in continuous learning and creating technology that delivers real value."
                    >{{ $settings['owner_bio'] ?? 'أهتم ببناء وتطوير الحلول التقنية التي تقدم قيمة حقيقية.' }}</p>

                </div>

                <!-- Founder Values -->
                <div class="nc-about-principles">

                    <article class="nc-about-principle">
                        <span class="nc-about-principle-number">01</span>
                        <div>
                            <h4 data-i18n="about_value_one_title">الابتكار</h4>
                            <p data-i18n="about_value_one_desc">
                                نحول الأفكار إلى حلول تقنية ذكية وعملية.
                            </p>
                        </div>
                    </article>

                    <article class="nc-about-principle">
                        <span class="nc-about-principle-number">02</span>
                        <div>
                            <h4 data-i18n="about_value_two_title">الجودة</h4>
                            <p data-i18n="about_value_two_desc">
                                نهتم بالتفاصيل والأداء وتجربة الاستخدام.
                            </p>
                        </div>
                    </article>

                    <article class="nc-about-principle">
                        <span class="nc-about-principle-number">03</span>
                        <div>
                            <h4 data-i18n="about_value_three_title">التطور المستمر</h4>
                            <p data-i18n="about_value_three_desc">
                                نتعلم باستمرار ونطور حلولنا لمواكبة المستقبل.
                            </p>
                        </div>
                    </article>

                </div>

                <!-- Brand Signature -->
                <div class="nc-about-signature">
                    <span class="nc-about-signature-mark">N</span>
                    <span>NASCODE</span>
                    <span class="nc-about-signature-line"></span>
                    <span data-i18n="about_profile_status">نبني المستقبل الرقمي</span>
                </div>

            </div>

        </div>
    </div>
</section>
