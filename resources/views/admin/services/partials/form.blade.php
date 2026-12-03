@php
    $currentService = $service ?? null;
@endphp

<div class="service-form-grid">
    <div class="service-form-field">
        <label>Service title <span>English</span></label>
        <input type="text" name="title_en" value="{{ old('title_en', $currentService?->title_en) }}" placeholder="e.g. Web Development" required>
        @error('title_en') <small class="service-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="service-form-field">
        <label>عنوان الخدمة <span>العربية</span></label>
        <input type="text" name="title_ar" dir="rtl" value="{{ old('title_ar', $currentService?->title_ar) }}" placeholder="مثلاً: تطوير المواقع" required>
        @error('title_ar') <small class="service-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="service-form-field">
        <label>Description <span>English</span></label>
        <textarea name="description_en" rows="5" placeholder="Describe what this service offers...">{{ old('description_en', $currentService?->description_en) }}</textarea>
        @error('description_en') <small class="service-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="service-form-field">
        <label>وصف الخدمة <span>العربية</span></label>
        <textarea name="description_ar" rows="5" dir="rtl" placeholder="اشرح تفاصيل الخدمة...">{{ old('description_ar', $currentService?->description_ar) }}</textarea>
        @error('description_ar') <small class="service-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="service-form-field">
        <label>Font Awesome Icon <span>Icon class</span></label>
        <div class="service-icon-input">
            <input type="text" id="serviceIconInput" name="icon" value="{{ old('icon', $currentService?->icon ?: 'fa-solid fa-code') }}" placeholder="fa-solid fa-code">
            <div class="service-icon-preview"><i id="serviceIconPreview" class="{{ old('icon', $currentService?->icon ?: 'fa-solid fa-code') }}"></i></div>
        </div>
        <small class="service-field-hint">Examples: fa-solid fa-code — fa-solid fa-globe — fa-solid fa-mobile-screen</small>
        @error('icon') <small class="service-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="service-form-field">
        <label>Display order <span>Lower number appears first</span></label>
        <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $currentService?->sort_order ?? 0) }}" required>
        @error('sort_order') <small class="service-field-error">{{ $message }}</small> @enderror
    </div>

    <label class="service-active-toggle">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $currentService?->is_active ?? true))>
        <span class="service-toggle-icon"><i class="fa-solid fa-eye"></i></span>
        <span><strong>Active service</strong><small>Enable this service to make it available for display.</small></span>
    </label>
</div>

<div class="service-form-actions">
    <a href="{{ route('admin.services.index') }}" class="service-cancel-button">Cancel</a>
    <button type="submit" class="services-primary-button">
        <i class="fa-solid fa-floppy-disk"></i>
        {{ isset($service) ? 'Save Changes' : 'Create Service' }}
    </button>
</div>