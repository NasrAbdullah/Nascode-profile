<main class="nc-error">
    <section class="nc-error-card" aria-labelledby="error-title">

        <a href="{{ url('/') }}" class="nc-error-brand" aria-label="NASCODE Home">
            <span class="nc-error-brand-mark" aria-hidden="true">N</span>
            <span>NASCODE</span>
        </a>

        <p class="nc-error-code" aria-label="Error {{ $code }}">
            {{ $code }}
        </p>

        <div class="nc-error-divider" aria-hidden="true"></div>

        <h1
            id="error-title"
            class="nc-error-title"
            data-error-page-title
            data-language-ar="{{ $titleAr }}"
            data-language-en="{{ $titleEn }}"
        >{{ $titleAr }}</h1>

        <p
            class="nc-error-description"
            data-language-ar="{{ $descriptionAr }}"
            data-language-en="{{ $descriptionEn }}"
        >{{ $descriptionAr }}</p>

        <div class="nc-error-actions">
            <a href="{{ url('/') }}" class="nc-error-button nc-error-button-primary">
                <span data-language-ar="العودة للرئيسية" data-language-en="Back to Home">
                    العودة للرئيسية
                </span>
            </a>

            <button
                type="button"
                class="nc-error-button"
                onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ url('/') }}'; }"
            >
                <span data-language-ar="العودة للصفحة السابقة" data-language-en="Go Back">
                    العودة للصفحة السابقة
                </span>
            </button>
        </div>

        <footer class="nc-error-footer">
            <span data-language-ar="استجابة النظام" data-language-en="SYSTEM RESPONSE">
                استجابة النظام
            </span>
            <span aria-hidden="true"> · </span>
            NASCODE
        </footer>
    </section>
</main>
