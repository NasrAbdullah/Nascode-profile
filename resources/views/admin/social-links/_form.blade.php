<form method="POST" action="{{ $action }}" class="social-form-card">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="social-form-card-heading">
        <div class="social-form-heading-icon"><i class="fa-solid fa-share-nodes"></i></div>
        <div>
            <h2>Platform information</h2>
            <p>Enter the details of your social connection.</p>
        </div>
    </div>

    <div class="social-form-grid">
        <div class="social-field">
            <label for="platform">Platform name <span>*</span></label>
            <input
                id="platform"
                type="text"
                name="platform"
                value="{{ old('platform', $socialLink?->platform) }}"
                placeholder="e.g. GitHub, LinkedIn, Instagram"
                required
                maxlength="255"
            >
            @error('platform')<small class="social-error">{{ $message }}</small>@enderror
        </div>

        <div class="social-field">
            <label for="url">Profile URL <span>*</span></label>
            <input
                id="url"
                type="url"
                name="url"
                value="{{ old('url', $socialLink?->url) }}"
                placeholder="https://example.com/your-profile"
                required
            >
            @error('url')<small class="social-error">{{ $message }}</small>@enderror
        </div>

        <div class="social-field">
            <label for="icon">Font Awesome icon class</label>
            <input
                id="icon"
                type="text"
                name="icon"
                value="{{ old('icon', $socialLink?->icon ?? 'fa-brands fa-github') }}"
                placeholder="fa-brands fa-github"
            >
            <small>Example: fa-brands fa-github</small>
            @error('icon')<small class="social-error">{{ $message }}</small>@enderror
        </div>

        <div class="social-field">
            <label for="sort_order">Display order</label>
            <input
                id="sort_order"
                type="number"
                min="0"
                name="sort_order"
                value="{{ old('sort_order', $socialLink?->sort_order ?? 0) }}"
                required
            >
            <small>Smaller numbers appear first.</small>
            @error('sort_order')<small class="social-error">{{ $message }}</small>@enderror
        </div>
    </div>

    <div class="social-preview-box">
        <div class="social-preview-icon" id="socialIconPreview">
            <i class="{{ old('icon', $socialLink?->icon ?? 'fa-brands fa-github') }}"></i>
        </div>
        <div>
            <strong id="socialNamePreview">{{ old('platform', $socialLink?->platform ?? 'Your platform') }}</strong>
            <span>Live icon preview</span>
        </div>
        <span class="social-preview-label">PREVIEW</span>
    </div>

    <label class="social-active-option">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            @checked(old('is_active', $socialLink?->is_active ?? true))
        >
        <span class="social-toggle-visual"></span>
        <span class="social-active-text">
            <strong>Make this platform active</strong>
            <small>Active links can be displayed on your public website.</small>
        </span>
    </label>

    <div class="social-form-actions">
        <a href="{{ route('admin.social-links.index') }}" class="social-cancel-button">Cancel</a>
        <button type="submit" class="social-submit-button">
            <i class="fa-solid fa-check"></i> {{ $buttonText }}
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const iconInput = document.getElementById('icon');
    const platformInput = document.getElementById('platform');
    const iconPreview = document.querySelector('#socialIconPreview i');
    const namePreview = document.getElementById('socialNamePreview');

    if (iconInput && iconPreview) {
        iconInput.addEventListener('input', function () {
            iconPreview.className = this.value.trim() || 'fa-solid fa-share-nodes';
        });
    }

    if (platformInput && namePreview) {
        platformInput.addEventListener('input', function () {
            namePreview.textContent = this.value.trim() || 'Your platform';
        });
    }
});
</script>