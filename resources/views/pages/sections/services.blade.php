<section id="services" class="nc-services-section">
    <div class="nc-container">

        {{-- Section Heading --}}
        <div class="nc-services-heading">
            <div class="nc-services-eyebrow">
                <span class="nc-services-eyebrow-line"></span>
                <span data-i18n="services_eyebrow">02 / خدماتنا</span>
            </div>

            <div class="nc-services-heading-content">
                <div>
                    <h2>
                        <span data-i18n="services_heading">حلول تقنية تصنع</span>
                        <span class="nc-services-gradient" data-i18n="services_highlight">
                            فرقاً حقيقياً
                        </span>
                    </h2>
                </div>

                <p data-i18n="services_intro">
                    نقدم خدمات تقنية متكاملة تساعدك على تحويل أفكارك إلى منتجات رقمية عملية واحترافية.
                </p>
            </div>
        </div>

        {{-- Services Grid --}}
        @if($services->isNotEmpty())
            <div class="nc-services-grid">
                @foreach($services as $service)
                    <article class="nc-service-card">

                        <div class="nc-service-card-top">
                            <span class="nc-service-number">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <span class="nc-service-icon">
                                <i class="{{ $service->icon ?: 'fa-solid fa-code' }}"
                                   aria-hidden="true"></i>
                            </span>
                        </div>

                        <div class="nc-service-content">
                            <h3
                                data-service-ar="{{ $service->title_ar }}"
                                data-service-en="{{ $service->title_en }}"
                            >{{ $service->title_ar }}</h3>

                            @if($service->description_ar || $service->description_en)
                                <p
                                    data-service-ar="{{ $service->description_ar ?? '' }}"
                                    data-service-en="{{ $service->description_en ?? '' }}"
                                >{{ $service->description_ar }}</p>
                            @endif
                        </div>

                        <div class="nc-service-card-footer">
                            <span data-i18n="services_learn_more">اكتشف الخدمة</span>
                            <i class="fa-solid fa-arrow-left nc-service-arrow"
                               aria-hidden="true"></i>
                        </div>

                        <span class="nc-service-card-glow"></span>
                    </article>
                @endforeach
            </div>
        @else
            <div class="nc-services-empty">
                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                <p data-i18n="services_empty">
                    نعمل على تجهيز خدماتنا، ترقبوا المزيد قريباً.
                </p>
            </div>
        @endif

        {{-- Bottom Note --}}
        <div class="nc-services-bottom">
            <span class="nc-services-bottom-line"></span>
            <p data-i18n="services_bottom_note">
                كل فكرة تستحق حلاً تقنياً مميزاً.
            </p>
            <a href="#contact" class="nc-services-contact">
                <span data-i18n="services_contact">لنتحدث عن مشروعك</span>
                <i class="fa-solid fa-arrow-up-right-from-square"
                   aria-hidden="true"></i>
            </a>
        </div>

    </div>
</section>