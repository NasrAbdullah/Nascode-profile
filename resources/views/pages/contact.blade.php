@extends('layouts.public')

@section('title', 'Contact | NASCODE')

@section('description', 'Get in touch with NASCODE to discuss your project, ideas, and digital solutions.')

@section('content')
@php
    $contactEmail = $settings['contact_email'] ?? $settings['site_email'] ?? 'nascode321@gmail.com';
    $contactPhone = $settings['contact_phone'] ?? null;
    $contactLocation = $settings['contact_location'] ?? null;
    $telegramLink = $socialLinks->firstWhere('platform', 'telegram');
@endphp

<section class="nc-contact-page" aria-labelledby="contact-page-title">
    <div class="nc-contact-page__ambient" aria-hidden="true"></div>

    <div class="nc-contact-page__container">

        {{-- HERO --}}
        <header class="nc-contact-hero">
            <div class="nc-contact-hero__top">
                <span class="nc-contact-page__eyebrow">
                    <span class="nc-contact-page__eyebrow-dot"></span>
                    <span data-i18n="contact_eyebrow">LET'S CONNECT</span>
                </span>

                <span class="nc-contact-hero__index">01 <i>/</i> CONTACT</span>
            </div>

            <div class="nc-contact-hero__content">
                <div class="nc-contact-hero__title-wrap">
                    <h1 id="contact-page-title" class="nc-contact-hero__title" dir="rtl">
                        <span data-i18n="contact_hero_line1"> لِنَبْنِ</span><span data-i18n="contact_hero_line2"> شَيْئًا </span><em data-i18n="contact_hero_line3"> عَظِيمًا.</em>
                    </h1>
                </div>

                <div class="nc-contact-hero__side">
                    <span class="nc-contact-hero__side-number">01—02</span>
                    <p data-i18n="contact_intro">
                        لديك فكرة أو مشروع؟ دعنا نحوله إلى تجربة رقمية تستحق أن تُبنى.
                    </p>
                </div>
            </div>

            <div class="nc-contact-hero__bottom">
                <span class="nc-contact-hero__availability">
                    <span class="nc-contact-page__pulse"></span>
                    <span data-i18n="contact_availability">AVAILABLE FOR PROJECTS</span>
                </span>

                <span class="nc-contact-hero__scroll">
                    SCROLL TO CONNECT
                    <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                </span>
            </div>
        </header>

        {{-- MAIN CONTENT --}}
        <div class="nc-contact-layout">

            {{-- CONTACT INFORMATION --}}
            <aside class="nc-contact-info" aria-labelledby="contact-info-title">
                <div class="nc-contact-section-label">
                    <span>01</span>
                    <span data-i18n="contact_info_label">THE CONNECTION</span>
                </div>

                <h2 id="contact-info-title" class="nc-contact-info__title"
                    data-i18n="contact_info_heading">
                    Let's talk about your next idea.
                </h2>

                <p class="nc-contact-info__description"
                   data-i18n="contact_info_description">
                    اختر وسيلة التواصل المناسبة، وسنكون سعداء بالاستماع إلى فكرتك.
                </p>

                <div class="nc-contact-details">

                    <a class="nc-contact-detail" href="mailto:{{ $contactEmail }}">
                        <span class="nc-contact-detail__icon">
                            <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        </span>
                        <span class="nc-contact-detail__body">
                            <small data-i18n="contact_email_label">EMAIL ADDRESS</small>
                            <strong>{{ $contactEmail }}</strong>
                        </span>
                        <i class="fa-solid fa-arrow-up-right-from-square nc-contact-detail__arrow"
                           aria-hidden="true"></i>
                    </a>

                    @if($contactPhone)
                        <a class="nc-contact-detail" href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}">
                            <span class="nc-contact-detail__icon">
                                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            </span>
                            <span class="nc-contact-detail__body">
                                <small data-i18n="contact_phone_label">PHONE NUMBER</small>
                                <strong dir="ltr">{{ $contactPhone }}</strong>
                            </span>
                            <i class="fa-solid fa-arrow-up-right-from-square nc-contact-detail__arrow"
                               aria-hidden="true"></i>
                        </a>
                    @endif

                    @if($contactLocation)
                        <div class="nc-contact-detail">
                            <span class="nc-contact-detail__icon">
                                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            </span>
                            <span class="nc-contact-detail__body">
                                <small data-i18n="contact_location_label">LOCATION</small>
                                <strong>{{ $contactLocation }}</strong>
                            </span>
                        </div>
                    @endif

                    @if($telegramLink)
                        <a class="nc-contact-detail"
                           href="{{ $telegramLink->url }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            <span class="nc-contact-detail__icon">
                                <i class="fa-brands fa-telegram" aria-hidden="true"></i>
                            </span>
                            <span class="nc-contact-detail__body">
                                <small>TELEGRAM</small>
                                <strong data-i18n="contact_follow">Connect with us</strong>
                            </span>
                            <i class="fa-solid fa-arrow-up-right-from-square nc-contact-detail__arrow"
                               aria-hidden="true"></i>
                        </a>
                    @endif

                </div>

                <div class="nc-contact-info__footer">
                    <div class="nc-contact-info__footer-mark">
                        <i class="fa-solid fa-terminal" aria-hidden="true"></i>
                        <span>NASCODE</span>
                    </div>
                    <span>IDEAS <i>·</i> DESIGN <i>·</i> DEVELOPMENT</span>
                </div>
            </aside>

            {{-- MESSAGE FORM --}}
            <div class="nc-contact-form-panel">
                <div class="nc-contact-section-label">
                    <span>02</span>
                    <span data-i18n="contact_form_label">SEND A MESSAGE</span>
                </div>

                <div class="nc-contact-form-heading">
                    <h2 data-i18n="contact_form_heading">Tell us what you're thinking.</h2>
                    <span class="nc-contact-form-heading__icon" aria-hidden="true">
                        <i class="fa-solid fa-paper-plane"></i>
                    </span>
                </div>

                @if(session('contact_success'))
                    <div class="nc-contact-alert nc-contact-alert--success" role="status">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        <span data-i18n="contact_success">
                            وصلت رسالتك بنجاح. شكراً لتواصلك معنا!
                        </span>
                    </div>
                @endif
                @if(session('contact_saved_email_failed'))
                    <div class="nc-contact-alert nc-contact-alert--error" role="alert">
                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                        <span data-i18n="contact_saved_email_failed">
                            تم حفظ رسالتك، لكن تعذّر إرسال إشعار البريد حالياً. يمكنك الاطمئنان إلى أن رسالتك محفوظة لدينا.
                        </span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="nc-contact-alert nc-contact-alert--error" role="alert">
                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                        <span data-i18n="contact_validation_error">
                            يرجى مراجعة الحقول والتأكد من صحة البيانات.
                        </span>
                    </div>
                @endif

                <form id="contact-form" class="nc-contact-form" action="{{ route('contact.store') }}" method="POST">
                    @csrf

                    {{-- Honeypot --}}
                    <div class="nc-contact-form__trap" aria-hidden="true">
                        <label for="contact-company-website">Company website</label>
                        <input id="contact-company-website"
                               type="text"
                               name="company_website"
                               tabindex="-1"
                               autocomplete="off">
                    </div>

                    <div class="nc-contact-form__row">
                        <div class="nc-contact-field">
                            <label for="contact-name">
                                <span data-i18n="contact_name">Your name</span>
                                <i>*</i>
                            </label>
                            <input id="contact-name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Enter your name"
                                   data-i18n-placeholder="contact_name_placeholder"
                                   minlength="2"
                                   maxlength="100"
                                   autocomplete="name"
                                   required
                                   aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
                            @error('name')
                                <small class="nc-contact-field__error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="nc-contact-field">
                            <label for="contact-email">
                                <span data-i18n="contact_email">Email address</span>
                                <i>*</i>
                            </label>
                            <input id="contact-email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="you@example.com"
                                   data-i18n-placeholder="contact_email_placeholder"
                                   maxlength="255"
                                   autocomplete="email"
                                   required
                                   dir="ltr"
                                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                            @error('email')
                                <small class="nc-contact-field__error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="nc-contact-field">
                        <label for="contact-subject">
                            <span data-i18n="contact_subject">Subject</span>
                            <i>*</i>
                        </label>
                        <input id="contact-subject"
                               type="text"
                               name="subject"
                               value="{{ old('subject') }}"
                               placeholder="What is this about?"
                               data-i18n-placeholder="contact_subject_placeholder"
                               minlength="3"
                               maxlength="150"
                               required
                               aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}">
                        @error('subject')
                            <small class="nc-contact-field__error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="nc-contact-field">
                        <label for="contact-message">
                            <span data-i18n="contact_message">Your message</span>
                            <i>*</i>
                        </label>
                        <textarea id="contact-message"
                                  name="message"
                                  rows="5"
                                  placeholder="Tell us about your idea..."
                                  data-i18n-placeholder="contact_message_placeholder"
                                  minlength="10"
                                  maxlength="5000"
                                  required
                                  aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}">{{ old('message') }}</textarea>
                        @error('message')
                            <small class="nc-contact-field__error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="nc-contact-form__bottom">
                        <p class="nc-contact-form__privacy">
                            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                            <span data-i18n="contact_privacy">
                                Your information is kept private and secure.
                            </span>
                        </p>

                        <button class="nc-contact-submit" type="submit">
                            <span data-i18n="contact_submit">Send Message</span>
                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <footer class="nc-contact-page__footer">
            <span>NASCODE <i>©</i> {{ date('Y') }}</span>
            <span data-i18n="contact_footer">لنجعل فكرتك واقعاً رقمياً.</span>
            <span>BUILT WITH PURPOSE.</span>
        </footer>

    </div>
</section>
@endsection
