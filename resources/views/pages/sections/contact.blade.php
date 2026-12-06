
<section class="nc-contact" id="contact">
    <div class="nc-contact__container">

        {{-- Header --}}
        <header class="nc-contact__heading">
            <span class="nc-contact__eyebrow" data-i18n="contact_eyebrow">
                NASCODE / CONTACT
            </span>

            <h2 class="nc-contact__title">
                <span data-i18n="contact_heading">لنبنِ شيئاً</span>
                <span class="nc-contact__title-accent"
                      data-i18n="contact_highlight">استثنائياً معاً.</span>
            </h2>

            <p class="nc-contact__intro" data-i18n="contact_intro">
                لديك فكرة أو مشروع؟ دعنا نحولها إلى تجربة رقمية تستحق أن تُبنى.
            </p>
        </header>

        {{-- Main layout --}}
        <div class="nc-contact__grid">

            {{-- Contact form --}}
            <div class="nc-contact__form-panel">
                <div class="nc-contact__panel-heading">
                    <span class="nc-contact__index">01</span>
                    <div>
                        <span class="nc-contact__panel-kicker"
                              data-i18n="contact_form_label">CONTACT</span>
                        <h3 data-i18n="contact_form_heading">أرسل رسالتك</h3>
                    </div>
                </div>

                @if (session('contact_success'))
                    <div class="nc-contact__alert nc-contact__alert--success"
                         role="status"
                         data-i18n="contact_success">
                        وصلت رسالتك بنجاح. شكراً لتواصلك معنا!
                    </div>
                @endif

                @if ($errors->any())
                    <div class="nc-contact__alert nc-contact__alert--error"
                         role="alert">
                        <span data-i18n="contact_validation_error">
                            يرجى مراجعة الحقول والتأكد من صحة البيانات.
                        </span>
                    </div>
                @endif

                <form class="nc-contact__form"
                      action="{{ route('contact.store') }}"
                      method="POST">
                    @csrf

                    {{-- Honeypot field --}}
                    <div class="nc-contact__trap" aria-hidden="true">
                        <label for="company_website">Website</label>
                        <input
                            id="company_website"
                            type="text"
                            name="company_website"
                            tabindex="-1"
                            autocomplete="off">
                    </div>

                    <div class="nc-contact__field">
                        <label for="contact-name" data-i18n="contact_name">
                            الاسم الكامل
                        </label>
                        <input
                            id="contact-name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="اكتب اسمك"
                            data-i18n-placeholder="contact_name_placeholder"
                            autocomplete="name"
                            minlength="2"
                            maxlength="100"
                            required
                            aria-describedby="contact-name-error">
                        @error('name')
                            <small class="nc-contact__field-error"
                                   id="contact-name-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="nc-contact__field">
                        <label for="contact-email" data-i18n="contact_email">
                            البريد الإلكتروني
                        </label>
                        <input
                            id="contact-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="name@example.com"
                            data-i18n-placeholder="contact_email_placeholder"
                            autocomplete="email"
                            maxlength="255"
                            required
                            aria-describedby="contact-email-error">
                        @error('email')
                            <small class="nc-contact__field-error"
                                   id="contact-email-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="nc-contact__field">
                        <label for="contact-subject" data-i18n="contact_subject">
                            موضوع الرسالة
                        </label>
                        <input
                            id="contact-subject"
                            type="text"
                            name="subject"
                            value="{{ old('subject') }}"
                            placeholder="ما موضوع تواصلك؟"
                            data-i18n-placeholder="contact_subject_placeholder"
                            minlength="3"
                            maxlength="150"
                            required
                            aria-describedby="contact-subject-error">
                        @error('subject')
                            <small class="nc-contact__field-error"
                                   id="contact-subject-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="nc-contact__field">
                        <label for="contact-message" data-i18n="contact_message">
                            تفاصيل الرسالة
                        </label>
                        <textarea
                            id="contact-message"
                            name="message"
                            rows="5"
                            placeholder="أخبرني عن فكرتك أو مشروعك..."
                            data-i18n-placeholder="contact_message_placeholder"
                            minlength="10"
                            maxlength="5000"
                            required
                            aria-describedby="contact-message-error">{{ old('message') }}</textarea>
                        @error('message')
                            <small class="nc-contact__field-error"
                                   id="contact-message-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <button class="nc-contact__submit" type="submit">
                        <span data-i18n="contact_submit">إرسال الرسالة</span>
                        <span class="nc-contact__submit-arrow" aria-hidden="true">←</span>
                    </button>

                    <p class="nc-contact__privacy" data-i18n="contact_privacy">
                        تُستخدم بياناتك للرد على رسالتك فقط.
                    </p>
                </form>
            </div>

            {{-- Contact information --}}
            <aside class="nc-contact__info-panel">
                <div class="nc-contact__panel-heading">
                    <span class="nc-contact__index">02</span>
                    <div>
                        <span class="nc-contact__panel-kicker"
                              data-i18n="contact_info_label">LET'S CONNECT</span>
                        <h3 data-i18n="contact_info_heading">قنوات التواصل</h3>
                    </div>
                </div>

                <p class="nc-contact__info-description"
                   data-i18n="contact_info_description">
                    اختر الطريقة التي تناسبك. يسعدني الاستماع إلى أفكارك ومناقشة مشروعك.
                </p>

                <div class="nc-contact__channels">

                    @php
                        $contactEmail = $settings['contact_email']
                            ?? $settings['site_email']
                            ?? 'nascode321@gmail.com';

                        $contactPhone = $settings['contact_phone'] ?? null;
                        $contactLocation = $settings['contact_location'] ?? null;
                    @endphp

                    @if ($contactEmail)
                        <a class="nc-contact__channel"
                           href="mailto:{{ $contactEmail }}">
                            <span class="nc-contact__channel-icon" aria-hidden="true">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <span class="nc-contact__channel-content">
                                <span class="nc-contact__channel-label" data-i18n="contact_email_label">EMAIL</span>
                                <span class="nc-contact__channel-value"
                                      dir="ltr">{{ $contactEmail }}</span>
                            </span>
                            <span class="nc-contact__channel-arrow" aria-hidden="true">↗</span>
                        </a>
                    @endif

                    @if ($contactPhone)
                        <a class="nc-contact__channel"
                           href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}">
                            <span class="nc-contact__channel-icon" aria-hidden="true">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <span class="nc-contact__channel-content">
                                <span class="nc-contact__channel-label"
                                      data-i18n="contact_phone_label">PHONE</span>
                                <span class="nc-contact__channel-value"
                                      dir="ltr">{{ $contactPhone }}</span>
                            </span>
                            <span class="nc-contact__channel-arrow" aria-hidden="true">↗</span>
                        </a>
                    @endif

                    @if ($contactLocation)
                        <div class="nc-contact__channel">
                            <span class="nc-contact__channel-icon" aria-hidden="true">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <span class="nc-contact__channel-content">
                                <span class="nc-contact__channel-label"
                                      data-i18n="contact_location_label">LOCATION</span>
                                <span class="nc-contact__channel-value">
                                    {{ $contactLocation }}
                                </span>
                            </span>
                        </div>
                    @endif

                    @foreach ($socialLinks as $socialLink)
                        @if (strtolower($socialLink->platform) === 'telegram')
                            <a class="nc-contact__channel"
                               href="{{ $socialLink->url }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <span class="nc-contact__channel-icon" aria-hidden="true">
                                    <i class="{{ $socialLink->icon }}"></i>
                                </span>
                                <span class="nc-contact__channel-content">
                                    <span class="nc-contact__channel-label">TELEGRAM</span>
                                    <span class="nc-contact__channel-value">
                                        {{ ucfirst($socialLink->platform) }}
                                    </span>
                                </span>
                                <span class="nc-contact__channel-arrow"
                                      aria-hidden="true">↗</span>
                            </a>
                        @endif
                    @endforeach

                </div>

                <div class="nc-contact__availability">
                    <span class="nc-contact__availability-dot"></span>
                    <span data-i18n="contact_availability">
                        منفتح على الأفكار والمشاريع الجديدة
                    </span>
                </div>

                <div class="nc-contact__signature">
                    <span>IDEAS</span>
                    <span class="nc-contact__signature-line"></span>
                    <span>DESIGN</span>
                    <span class="nc-contact__signature-line"></span>
                    <span>DEVELOPMENT</span>
                </div>
            </aside>

        </div>

        <footer class="nc-contact__footer">
            <span>NASCODE · DIGITAL SOLUTIONS</span>
            <span data-i18n="contact_footer">لنجعل فكرتك واقعاً رقمياً.</span>
        </footer>
    </div>
</section>

