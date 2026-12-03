@extends('admin.layouts.app')

@section('title', 'Site Settings')
@section('page-name', 'Site Settings')

@section('content')
<div class="settings-page">

    @if(session('success'))
        <div class="settings-alert settings-success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="settings-alert settings-error">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                <strong>Please check the information you entered.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <section class="settings-hero">
        <div class="settings-hero-content">
            <div class="settings-eyebrow"><span></span> NASCODE / SYSTEM CONFIGURATION</div>
            <h1>Control your <span>world.</span></h1>
            <p>
                Your website, your identity, your rules.
                Configure your digital experience from one central workspace.
            </p>
            <div class="settings-hero-meta">
                <span><i class="fa-solid fa-sliders"></i> Centralized control</span>
                <span><i class="fa-solid fa-lock"></i> Admin workspace</span>
            </div>
        </div>

        <div class="settings-hero-art">
            <div class="settings-art-ring settings-ring-one"></div>
            <div class="settings-art-ring settings-ring-two"></div>
            <div class="settings-art-center"><i class="fa-solid fa-gear"></i></div>
            <span class="settings-art-orbit settings-orbit-one"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
            <span class="settings-art-orbit settings-orbit-two"><i class="fa-solid fa-globe"></i></span>
        </div>
    </section>

    <div class="settings-heading">
        <div>
            <div class="settings-kicker">CONFIGURATION WORKSPACE</div>
            <h2>Website preferences</h2>
            <p>Everything that defines your website, organized in one place.</p>
        </div>
        <div class="settings-secure-label">
            <i class="fa-solid fa-shield-halved"></i> PRIVATE SETTINGS
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" id="settingsForm">
        @csrf
        @method('PUT')

        <div class="settings-workspace">

            <aside class="settings-navigation">
                <div class="settings-nav-heading">SETTINGS MENU</div>

                <button type="button" class="settings-tab active" data-tab="general">
                    <span class="settings-tab-icon"><i class="fa-solid fa-globe"></i></span>
                    <span><strong>General</strong><small>Website identity</small></span>
                    <i class="fa-solid fa-chevron-right settings-tab-arrow"></i>
                </button>

                <button type="button" class="settings-tab" data-tab="profile">
                    <span class="settings-tab-icon"><i class="fa-solid fa-user-astronaut"></i></span>
                    <span><strong>Profile</strong><small>Personal information</small></span>
                    <i class="fa-solid fa-chevron-right settings-tab-arrow"></i>
                </button>

                <button type="button" class="settings-tab" data-tab="contact">
                    <span class="settings-tab-icon"><i class="fa-solid fa-address-book"></i></span>
                    <span><strong>Contact</strong><small>Communication details</small></span>
                    <i class="fa-solid fa-chevron-right settings-tab-arrow"></i>
                </button>

                <button type="button" class="settings-tab" data-tab="seo">
                    <span class="settings-tab-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <span><strong>SEO</strong><small>Search visibility</small></span>
                    <i class="fa-solid fa-chevron-right settings-tab-arrow"></i>
                </button>

                <button type="button" class="settings-tab" data-tab="footer">
                    <span class="settings-tab-icon"><i class="fa-solid fa-window-maximize"></i></span>
                    <span><strong>Footer</strong><small>Bottom section</small></span>
                    <i class="fa-solid fa-chevron-right settings-tab-arrow"></i>
                </button>

                <div class="settings-nav-bottom">
                    <i class="fa-solid fa-circle-info"></i>
                    <p>Changes are saved to your website database when you click Save Settings.</p>
                </div>
            </aside>

            <main class="settings-content">

                {{-- GENERAL --}}
                <section class="settings-panel active" id="panel-general">
                    <div class="settings-panel-heading">
                        <div class="settings-panel-icon"><i class="fa-solid fa-globe"></i></div>
                        <div>
                            <div class="settings-kicker">01 / WEBSITE IDENTITY</div>
                            <h2>General settings</h2>
                            <p>Define your website name, language and introduction.</p>
                        </div>
                    </div>

                    <div class="settings-fields">
                        <div class="settings-field">
                            <label for="site_name">Website name</label>
                            <input id="site_name" name="settings[site_name]" value="{{ old('settings.site_name', $settings['site_name'] ?? '') }}" placeholder="NASCODE">
                            <small>The name of your website.</small>
                            @error('settings.site_name')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field">
                            <label for="site_tagline">Website tagline</label>
                            <input id="site_tagline" name="settings[site_tagline]" value="{{ old('settings.site_tagline', $settings['site_tagline'] ?? '') }}" placeholder="Turning ideas into digital experiences">
                            <small>A short phrase that represents your brand.</small>
                            @error('settings.site_tagline')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field full-field">
                            <label for="site_description">Website description</label>
                            <textarea id="site_description" name="settings[site_description]" rows="4" placeholder="Describe your website...">{{ old('settings.site_description', $settings['site_description'] ?? '') }}</textarea>
                            <small>A general introduction to your website.</small>
                            @error('settings.site_description')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field">
                            <label for="default_language">Default language</label>
                            <select id="default_language" name="settings[default_language]">
                                <option value="ar" @selected(old('settings.default_language', $settings['default_language'] ?? 'ar') === 'ar')>Arabic</option>
                                <option value="en" @selected(old('settings.default_language', $settings['default_language'] ?? 'ar') === 'en')>English</option>
                            </select>
                            <small>The preferred default language.</small>
                            @error('settings.default_language')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </section>

                {{-- PROFILE --}}
                <section class="settings-panel" id="panel-profile">
                    <div class="settings-panel-heading">
                        <div class="settings-panel-icon"><i class="fa-solid fa-user-astronaut"></i></div>
                        <div>
                            <div class="settings-kicker">02 / PERSONAL IDENTITY</div>
                            <h2>Profile settings</h2>
                            <p>Manage the identity and introduction shown on your portfolio.</p>
                        </div>
                    </div>

                    <div class="settings-fields">
                        <div class="settings-field">
                            <label for="owner_name">Your name</label>
                            <input id="owner_name" name="settings[owner_name]" value="{{ old('settings.owner_name', $settings['owner_name'] ?? '') }}" placeholder="Your full name">
                            <small>The name displayed on your portfolio.</small>
                            @error('settings.owner_name')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field">
                            <label for="owner_title">Professional title</label>
                            <input id="owner_title" name="settings[owner_title]" value="{{ old('settings.owner_title', $settings['owner_title'] ?? '') }}" placeholder="Full Stack Developer">
                            <small>Your professional role or specialty.</small>
                            @error('settings.owner_title')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field full-field">
                            <label for="owner_bio">Personal biography</label>
                            <textarea id="owner_bio" name="settings[owner_bio]" rows="6" placeholder="Tell visitors about yourself...">{{ old('settings.owner_bio', $settings['owner_bio'] ?? '') }}</textarea>
                            <small>A short biography that introduces you and your work.</small>
                            @error('settings.owner_bio')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </section>

                {{-- CONTACT --}}
                <section class="settings-panel" id="panel-contact">
                    <div class="settings-panel-heading">
                        <div class="settings-panel-icon"><i class="fa-solid fa-address-book"></i></div>
                        <div>
                            <div class="settings-kicker">03 / COMMUNICATION CHANNELS</div>
                            <h2>Contact settings</h2>
                            <p>Choose how visitors can reach you.</p>
                        </div>
                    </div>

                    <div class="settings-fields">
                        <div class="settings-field">
                            <label for="contact_email">Contact email</label>
                            <input id="contact_email" type="email" name="settings[contact_email]" value="{{ old('settings.contact_email', $settings['contact_email'] ?? '') }}" placeholder="hello@example.com">
                            <small>Your public contact email.</small>
                            @error('settings.contact_email')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field">
                            <label for="contact_phone">Phone number</label>
                            <input id="contact_phone" name="settings[contact_phone]" value="{{ old('settings.contact_phone', $settings['contact_phone'] ?? '') }}" placeholder="+967 ...">
                            <small>Your preferred contact number.</small>
                            @error('settings.contact_phone')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field">
                            <label for="whatsapp_number">WhatsApp number</label>
                            <input id="whatsapp_number" name="settings[whatsapp_number]" value="{{ old('settings.whatsapp_number', $settings['whatsapp_number'] ?? '') }}" placeholder="967XXXXXXXXX">
                            <small>Use the international format without spaces or +.</small>
                            @error('settings.whatsapp_number')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field">
                            <label for="contact_location">Location</label>
                            <input id="contact_location" name="settings[contact_location]" value="{{ old('settings.contact_location', $settings['contact_location'] ?? '') }}" placeholder="City, Country">
                            <small>Your public location.</small>
                            @error('settings.contact_location')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </section>

                {{-- SEO --}}
                <section class="settings-panel" id="panel-seo">
                    <div class="settings-panel-heading">
                        <div class="settings-panel-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                        <div>
                            <div class="settings-kicker">04 / SEARCH VISIBILITY</div>
                            <h2>SEO settings</h2>
                            <p>Prepare your website information for search engines.</p>
                        </div>
                    </div>

                    <div class="settings-fields">
                        <div class="settings-field full-field">
                            <label for="seo_title">SEO title</label>
                            <input id="seo_title" name="settings[seo_title]" value="{{ old('settings.seo_title', $settings['seo_title'] ?? '') }}" placeholder="NASCODE | Developer Portfolio">
                            <small>The title that may appear in search results and browser tabs.</small>
                            @error('settings.seo_title')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field full-field">
                            <label for="seo_description">SEO description</label>
                            <textarea id="seo_description" name="settings[seo_description]" rows="4" placeholder="A short description of your website for search engines...">{{ old('settings.seo_description', $settings['seo_description'] ?? '') }}</textarea>
                            <small>A concise summary of your website.</small>
                            @error('settings.seo_description')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field full-field">
                            <label for="seo_keywords">SEO keywords</label>
                            <textarea id="seo_keywords" name="settings[seo_keywords]" rows="3" placeholder="Laravel, PHP, Web Development, NASCODE">{{ old('settings.seo_keywords', $settings['seo_keywords'] ?? '') }}</textarea>
                            <small>Separate keywords with commas.</small>
                            @error('settings.seo_keywords')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </section>

                {{-- FOOTER --}}
                <section class="settings-panel" id="panel-footer">
                    <div class="settings-panel-heading">
                        <div class="settings-panel-icon"><i class="fa-solid fa-window-maximize"></i></div>
                        <div>
                            <div class="settings-kicker">05 / WEBSITE FOOTER</div>
                            <h2>Footer settings</h2>
                            <p>Customize the text displayed at the bottom of your website.</p>
                        </div>
                    </div>

                    <div class="settings-fields">
                        <div class="settings-field full-field">
                            <label for="footer_text">Footer description</label>
                            <textarea id="footer_text" name="settings[footer_text]" rows="4" placeholder="A short message displayed in your website footer...">{{ old('settings.footer_text', $settings['footer_text'] ?? '') }}</textarea>
                            <small>A short message or brand statement.</small>
                            @error('settings.footer_text')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="settings-field full-field">
                            <label for="copyright_text">Copyright text</label>
                            <input id="copyright_text" name="settings[copyright_text]" value="{{ old('settings.copyright_text', $settings['copyright_text'] ?? '') }}" placeholder="© 2026 NASCODE. All rights reserved.">
                            <small>The copyright line shown in the footer.</small>
                            @error('settings.copyright_text')<small class="settings-field-error">{{ $message }}</small>@enderror
                        </div>
                    </div>
                </section>

                <div class="settings-save-bar">
                    <div class="settings-save-note">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span>All changes are stored in your database.</span>
                    </div>

                    <button type="submit" class="settings-save-button">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Settings
                    </button>
                </div>

            </main>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.settings-tab');
    const panels = document.querySelectorAll('.settings-panel');

    function activateTab(name) {
        tabs.forEach(tab => {
            tab.classList.toggle('active', tab.dataset.tab === name);
        });

        panels.forEach(panel => {
            panel.classList.toggle('active', panel.id === 'panel-' + name);
        });
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            activateTab(this.dataset.tab);
        });
    });

    const firstInvalid = document.querySelector('.settings-field-error');
    if (firstInvalid) {
        const panel = firstInvalid.closest('.settings-panel');
        if (panel) {
            activateTab(panel.id.replace('panel-', ''));
            panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
});
</script>
@endsection