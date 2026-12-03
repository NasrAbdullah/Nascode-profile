@php
    $currentSkill = $skill ?? null;
@endphp

<div class="skill-form-grid">
    <div class="skill-form-field">
        <label>Skill name <span>English</span></label>
        <input type="text" name="name_en" value="{{ old('name_en', $currentSkill?->name_en) }}" placeholder="e.g. Laravel" required>
        @error('name_en') <small class="skill-error">{{ $message }}</small> @enderror
    </div>

    <div class="skill-form-field">
        <label>اسم المهارة <span>العربية</span></label>
        <input type="text" name="name_ar" dir="rtl" value="{{ old('name_ar', $currentSkill?->name_ar) }}" placeholder="مثلاً: لارافيل" required>
        @error('name_ar') <small class="skill-error">{{ $message }}</small> @enderror
    </div>

    <div class="skill-form-field">
        <label>URL Slug <span>Optional</span></label>
        <input type="text" name="slug" value="{{ old('slug', $currentSkill?->slug) }}" placeholder="laravel">
        @error('slug') <small class="skill-error">{{ $message }}</small> @enderror
    </div>

    <div class="skill-form-field">
        <label>Category <span>Optional</span></label>
        <input type="text" name="category" value="{{ old('category', $currentSkill?->category) }}" placeholder="Backend Development">
        @error('category') <small class="skill-error">{{ $message }}</small> @enderror
    </div>

    <div class="skill-form-field">
        <label>Icon class <span>Font Awesome</span></label>
        <input type="text" name="icon" value="{{ old('icon', $currentSkill?->icon) }}" placeholder="fa-brands fa-laravel">
        <small>Example: fa-brands fa-python or fa-solid fa-code</small>
        @error('icon') <small class="skill-error">{{ $message }}</small> @enderror
    </div>

    <div class="skill-form-field">
        <label>Sort order <span>Display sequence</span></label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $currentSkill?->sort_order ?? 0) }}">
        @error('sort_order') <small class="skill-error">{{ $message }}</small> @enderror
    </div>

    <div class="skill-form-field skill-proficiency-field">
        <label>Proficiency level <strong id="proficiencyValue">{{ old('proficiency', $currentSkill?->proficiency ?? 75) }}%</strong></label>
        <input id="proficiencyRange" type="range" name="proficiency" min="0" max="100" value="{{ old('proficiency', $currentSkill?->proficiency ?? 75) }}">
        <div class="skill-range-labels"><span>Beginner · 0%</span><span>Expert · 100%</span></div>
        @error('proficiency') <small class="skill-error">{{ $message }}</small> @enderror
    </div>

    <label class="skill-featured-toggle">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $currentSkill?->is_featured ?? false))>
        <span class="featured-toggle-icon"><i class="fa-solid fa-star"></i></span>
        <span><strong>Featured skill</strong><small>Highlight this skill in your portfolio.</small></span>
    </label>
</div>

<div class="skill-form-actions">
    <a href="{{ route('admin.skills.index') }}" class="skills-cancel-button">Cancel</a>
    <button type="submit" class="skills-primary-button">
        <i class="fa-solid fa-floppy-disk"></i> {{ isset($skill) ? 'Save Changes' : 'Create Skill' }}
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const range = document.getElementById('proficiencyRange');
    const output = document.getElementById('proficiencyValue');
    if (range && output) {
        range.addEventListener('input', () => output.textContent = range.value + '%');
    }
});
</script>