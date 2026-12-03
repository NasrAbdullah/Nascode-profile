@php
    $currentCategory = $category ?? null;
@endphp

<div class="category-form-grid">
    <div class="category-form-field">
        <label>Category name <span>English</span></label>
        <input type="text" name="name_en" value="{{ old('name_en', $currentCategory?->name_en) }}" placeholder="e.g. Web Development" required>
        @error('name_en') <small class="category-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="category-form-field">
        <label>اسم التصنيف <span>العربية</span></label>
        <input type="text" name="name_ar" dir="rtl" value="{{ old('name_ar', $currentCategory?->name_ar) }}" placeholder="مثلاً: تطوير الويب" required>
        @error('name_ar') <small class="category-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="category-form-field full-width">
        <label>URL Slug <span>Optional — generated automatically</span></label>
        <input type="text" name="slug" value="{{ old('slug', $currentCategory?->slug) }}" placeholder="web-development">
        @error('slug') <small class="category-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="category-form-field">
        <label>Description <span>English</span></label>
        <textarea name="description_en" rows="4" placeholder="Describe this category...">{{ old('description_en', $currentCategory?->description_en) }}</textarea>
        @error('description_en') <small class="category-field-error">{{ $message }}</small> @enderror
    </div>

    <div class="category-form-field">
        <label>الوصف <span>العربية</span></label>
        <textarea name="description_ar" rows="4" dir="rtl" placeholder="اكتب وصف التصنيف...">{{ old('description_ar', $currentCategory?->description_ar) }}</textarea>
        @error('description_ar') <small class="category-field-error">{{ $message }}</small> @enderror
    </div>

    <label class="category-active-toggle">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $currentCategory?->is_active ?? true))>
        <span class="category-toggle-icon"><i class="fa-solid fa-eye"></i></span>
        <span><strong>Active category</strong><small>Allow this category to be available in your portfolio.</small></span>
    </label>
</div>

<div class="category-form-actions">
    <a href="{{ route('admin.categories.index') }}" class="category-cancel-button">Cancel</a>
    <button type="submit" class="categories-primary-button">
        <i class="fa-solid fa-floppy-disk"></i>
        {{ isset($category) ? 'Save Changes' : 'Create Category' }}
    </button>
</div>