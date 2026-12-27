<div class="project-form-page">

    <a href="{{ route('admin.projects.index') }}" class="back-to-projects">
        <i class="fa-solid fa-arrow-left"></i>
        Back to projects
    </a>

    <div class="projects-heading form-page-heading">
        <div>
            <div class="eyebrow"><span class="eyebrow-line"></span> PROJECT WORKSPACE</div>
            <h1>{{ $formTitle }}</h1>
            <p>{{ $formDescription }}</p>
        </div>

        <div class="form-language-indicator">
            <span class="language-dot"></span>
            Arabic + English
        </div>
    </div>

    @if($errors->any())
        <div class="project-alert error-alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Please review the following fields:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form
        action="{{ $formAction }}"
        method="POST"
        enctype="multipart/form-data"
        class="project-editor-form"
    >
        @csrf

        @if($formMethod === 'PUT')
            @method('PUT')
        @endif

        <div class="project-form-layout">

            <div class="project-form-main">

                <section class="form-section">
                    <div class="form-section-heading">
                        <div class="form-section-number">01</div>
                        <div>
                            <h2>Project identity</h2>
                            <p>Give your project a clear name in both languages.</p>
                        </div>
                    </div>

                    <div class="bilingual-fields">

                        <div class="language-field-group english-fields">
                            <div class="language-heading">
                                <span class="language-flag">EN</span>
                                <strong>English content</strong>
                                <span>LTR</span>
                            </div>

                            <label for="title_en">Project title <b>*</b></label>
                            <input
                                id="title_en"
                                type="text"
                                name="title_en"
                                value="{{ old('title_en', $project->title_en) }}"
                                placeholder="e.g. Smart Task Manager"
                                required
                                maxlength="255"
                            >
                            @error('title_en') <small class="field-error">{{ $message }}</small> @enderror

                            <label for="description_en">Project description</label>
                            <textarea
                                id="description_en"
                                name="description_en"
                                rows="5"
                                placeholder="Describe the idea, purpose, and key features..."
                            >{{ old('description_en', $project->description_en) }}</textarea>
                            @error('description_en') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="language-field-group arabic-fields">
                            <div class="language-heading">
                                <span class="language-flag arabic-flag">AR</span>
                                <strong>المحتوى العربي</strong>
                                <span>RTL</span>
                            </div>

                            <label for="title_ar">عنوان المشروع <b>*</b></label>
                            <input
                                id="title_ar"
                                type="text"
                                name="title_ar"
                                dir="rtl"
                                value="{{ old('title_ar', $project->title_ar) }}"
                                placeholder="مثال: نظام إدارة المهام الذكي"
                                required
                                maxlength="255"
                            >
                            @error('title_ar') <small class="field-error">{{ $message }}</small> @enderror

                            <label for="description_ar">وصف المشروع</label>
                            <textarea
                                id="description_ar"
                                name="description_ar"
                                rows="5"
                                dir="rtl"
                                placeholder="اشرح فكرة المشروع وأهدافه وأهم مميزاته..."
                            >{{ old('description_ar', $project->description_ar) }}</textarea>
                            @error('description_ar') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                    </div>
                </section>

                <section class="form-section">
                    <div class="form-section-heading">
                        <div class="form-section-number">02</div>
                        <div>
                            <h2>Project media</h2>
                            <p>Upload a beautiful image to represent your work.</p>
                        </div>
                    </div>

                    <label class="upload-area" for="image">
                        <input
                            id="image"
                            type="file"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                        <div id="imageUploadPlaceholder" class="upload-placeholder">
                            <div class="upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <strong>Drop your project image here</strong>
                            <span>or click to browse your files</span>
                            <small>JPG, PNG or WEBP · Maximum 4MB</small>
                        </div>

                        <img
                            id="projectImagePreview"
                            class="project-image-preview"
                            src="{{ $project->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($project->image) : '' }}"
                            alt="Project image preview"
                            style="{{ $project->image ? 'display:block' : 'display:none' }}"
                        >
                    </label>

                    @error('image') <small class="field-error">{{ $message }}</small> @enderror
                    <p class="form-hint">A landscape image with a 16:9 ratio is recommended.</p>
                </section>

                <section class="form-section">
                    <div class="form-section-heading">
                        <div class="form-section-number">03</div>
                        <div>
                            <h2>Technology stack</h2>
                            <p>Select the skills and technologies used in this project.</p>
                        </div>
                    </div>

                    @php
                        $selectedSkills = old('skills', $project->exists ? $project->skills->pluck('id')->all() : []);
                    @endphp

                    @if($skills->count())
                        <div class="skills-selection">
                            @foreach($skills as $skill)
                                <label class="skill-option">
                                    <input
                                        type="checkbox"
                                        name="skills[]"
                                        value="{{ $skill->id }}"
                                        @checked(in_array($skill->id, $selectedSkills))
                                    >
                                    <span class="skill-check"><i class="fa-solid fa-check"></i></span>
                                    <span class="skill-option-name">
                                        {{ $skill->name_en ?: $skill->name_ar }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div class="form-empty-note">
                            <i class="fa-solid fa-circle-info"></i>
                            No skills have been added yet. You can create skills first, then link them to projects.
                        </div>
                    @endif
                </section>

                <section class="form-section">
                    <div class="form-section-heading">
                        <div class="form-section-number">04</div>
                        <div>
                            <h2>Project links</h2>
                            <p>Connect visitors with your source code and live project.</p>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="github_url"><i class="fa-brands fa-github"></i> GitHub repository URL</label>
                        <input
                            id="github_url"
                            type="url"
                            name="github_url"
                            value="{{ old('github_url', $project->github_url) }}"
                            placeholder="https://github.com/username/project"
                        >
                        @error('github_url') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-field">
                        <label for="live_url"><i class="fa-solid fa-arrow-up-right-from-square"></i> Live preview URL</label>
                        <input
                            id="live_url"
                            type="url"
                            name="live_url"
                            value="{{ old('live_url', $project->live_url) }}"
                            placeholder="https://your-project.com"
                        >
                        @error('live_url') <small class="field-error">{{ $message }}</small> @enderror
                    </div>
                </section>

            </div>

            <aside class="project-form-sidebar">

                <section class="form-section settings-section">
                    <div class="form-section-heading">
                        <div class="form-section-number">05</div>
                        <div>
                            <h2>Project settings</h2>
                            <p>Organize how your project is displayed.</p>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="category_id">Category</label>
                        <select id="category_id" name="category_id">
                            <option value="">Choose a category</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected((string)old('category_id', $project->category_id) === (string)$category->id)
                                >
                                    {{ $category->name_en ?: $category->name_ar }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-field">
                        <label for="slug">Project slug</label>
                        <input
                            id="slug"
                            type="text"
                            name="slug"
                            value="{{ old('slug', $project->slug) }}"
                            placeholder="smart-task-manager"
                        >
                        <small class="field-hint">Leave empty to generate it automatically from the English title.</small>
                        @error('slug') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-field">
                        <label for="status">Development status</label>
                        <select id="status" name="status" required>
                            <option value="completed" @selected(old('status', $project->status ?: 'completed') === 'completed')>Completed</option>
                            <option value="in_progress" @selected(old('status', $project->status) === 'in_progress')>In progress</option>
                            <option value="planned" @selected(old('status', $project->status) === 'planned')>Planned</option>
                        </select>
                        @error('status') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-field">
                        <label for="sort_order">Display order</label>
                        <input
                            id="sort_order"
                            type="number"
                            name="sort_order"
                            min="0"
                            value="{{ old('sort_order', $project->sort_order ?? 0) }}"
                        >
                    </div>

                    <div class="settings-divider"></div>

                    <label class="toggle-setting">
                        <span class="toggle-copy">
                            <strong>Publish project</strong>
                            <small>Make this project visible on your website.</small>
                        </span>
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published ?? false))>
                        <span class="toggle-track"></span>
                    </label>

                    <label class="toggle-setting">
                        <span class="toggle-copy">
                            <strong>Featured project</strong>
                            <small>Highlight this project in your portfolio.</small>
                        </span>
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured ?? false))>
                        <span class="toggle-track"></span>
                    </label>

                </section>

                <div class="form-actions">
                    <button type="submit" class="form-submit-button">
                        <i class="fa-solid fa-check"></i>
                        {{ $submitLabel }}
                    </button>

                    <a href="{{ route('admin.projects.index') }}" class="form-cancel-button">
                        Cancel
                    </a>
                </div>

                <div class="form-security-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Your changes are saved securely to your NASCODE database.</span>
                </div>

            </aside>

        </div>

    </form>
</div>
