@extends('layouts.public')

@section('title', 'Skills & Technologies | NASCODE')
@section('description', 'Explore the programming skills, technologies, software and tools used by NASCODE.')

@section('content')

@php
    $skillCategories = $skills
        ->pluck('category')
        ->filter()
        ->unique()
        ->values();

    $toolCategoriesList = collect($tools)
        ->pluck('category')
        ->filter()
        ->unique()
        ->values();

    $allCategories = $skillCategories
        ->merge($toolCategoriesList)
        ->unique()
        ->values();

        $technologyColors = [
            // Programming Languages & Frameworks
            'Laravel' => '#FF2D20',
            'PHP' => '#777BB4',
            'MySQL' => '#00758F',
            'JavaScript' => '#F7DF1E',
            'HTML5' => '#E34F26',
            'C++' => '#00599C',
            'Java' => '#ED8B00',
            'Python' => '#3776AB',
            'C#' => '#9B4F96',
            'SQL Server' => '#CC2927',
            'CSS3' => '#1572B6',
            'Tailwind CSS' => '#06B6D4',
            'Git' => '#F05032',
            'GitHub' => '#FFFFFF',

            // Development Tools
            'Visual Studio Code' => '#007ACC',
            'Visual Studio' => '#5C2D91',
            'XAMPP' => '#FB7A24',
            'Composer' => '#885630',
            'Vite' => '#646CFF',
            'Postman' => '#FF6C37',

            // Cybersecurity & Networking
            'Kali Linux' => '#557C94',
            'Ubuntu' => '#E95420',
            'Nmap' => '#4E9A06',
            'Wireshark' => '#1679A7',
            'Cisco Networking' => '#049FD9',
            'VMware' => '#607078',

            // Design & Productivity
            'Adobe Photoshop' => '#31A8FF',
            'Notion' => '#FFFFFF',
            'Trello' => '#0052CC',
            'draw.io' => '#F08705',

            // Deployment
            'Alwaysdata' => '#E94E1B',

            // Python & Automation
            'python-telegram-bot' => '#3776AB',
            'python-dotenv' => '#E5C07B',
            'BotFather' => '#229ED9',

            // Security & Password Management
            'Bitwarden' => '#175DDC',
        ];
@endphp

<div class="nc-skills-page">

    {{-- PAGE HEADER --}}
    


    {{-- PAGE INTRO --}}
    <section class="nc-skills-hero">
        <div class="nc-container">

            <div class="nc-skills-hero-content">

                <div class="nc-skills-eyebrow">
                    <span></span>
                    <span data-language-ar="رحلتي التقنية وأدواتي" data-language-en="MY TECH STACK & EXPERTISE">
                        رحلتي التقنية وأدواتي
                    </span>
                </div>

                <h1>
                    <span data-language-ar="المهارات التي أبني بها" data-language-en="The Skills Behind">المهارات التي أبني بها</span>
                    <span class="nc-skills-gradient"
                          data-language-ar="المستقبل الرقمي" data-language-en="Digital Innovation">
                        المستقبل الرقمي
                    </span>
                </h1>

                <p data-language-ar="مجموعة من لغات البرمجة والتقنيات والبرامج والأدوات التي أستخدمها في التعلم والتطوير وبناء الحلول الرقمية."
                   data-language-en="A collection of programming languages, technologies, software, and tools I use to learn, develop, and build digital solutions.">
                    مجموعة من لغات البرمجة والتقنيات والبرامج والأدوات التي أستخدمها في التعلم والتطوير وبناء الحلول الرقمية.
                </p>

                <div class="nc-skills-hero-stats">
                    <div>
                        <strong>{{ $skills->count() }}</strong>
                        <span data-language-ar="مهارة تقنية" data-language-en="Technical Skills">مهارة تقنية</span>
                    </div>

                    <div>
                        <strong>{{ count($tools) }}</strong>
                        <span data-language-ar="أداة وتقنية" data-language-en="Tools & Software">أداة وتقنية</span>
                    </div>

                    <div>
                        <strong>{{ $allCategories->count() }}</strong>
                        <span data-language-ar="تصنيف" data-language-en="Categories">تصنيف</span>
                    </div>
                </div>

            </div>

            <div class="nc-skills-hero-decoration">
                <div class="nc-skills-orbit nc-skills-orbit-one"></div>
                <div class="nc-skills-orbit nc-skills-orbit-two"></div>

                <div class="nc-skills-code-card">
                    <div class="nc-skills-code-top">
                        <span></span><span></span><span></span>
                        <small>NASCODE / SKILLS</small>
                    </div>

                    <div class="nc-skills-code-content" dir="ltr">
                        <p><span>const</span> developer = {</p>
                        <p class="indent">name: <b>'NASCODE'</b>,</p>
                        <p class="indent">passion: <b>'Technology'</b>,</p>
                        <p class="indent">mindset: <b>'Keep Learning'</b>,</p>
                        <p class="indent">status: <b class="code-green">'Building'</b></p>
                        <p>};</p>
                        <p class="code-last">developer.<span>create()</span><i></i></p>
                    </div>
                </div>

                <span class="nc-skills-floating-icon icon-code"><i class="fa-solid fa-code"></i></span>
                <span class="nc-skills-floating-icon icon-terminal"><i class="fa-solid fa-terminal"></i></span>
                <span class="nc-skills-floating-icon icon-database"><i class="fa-solid fa-database"></i></span>
            </div>

        </div>
    </section>


    {{-- FILTERS --}}
    <section class="nc-skills-content">
        <div class="nc-container">

            <div class="nc-skills-section-heading">
                <div>
                    <span class="nc-skills-section-kicker">01 / KNOWLEDGE BASE</span>
                    <h2 data-language-ar="المهارات والتقنيات" data-language-en="Skills & Technologies">
                        المهارات والتقنيات
                    </h2>
                    <p data-language-ar="المهارات المسجلة في قاعدة بيانات NASCODE."
                       data-language-en="Skills registered in the NASCODE database.">
                        المهارات المسجلة في قاعدة بيانات NASCODE.
                    </p>
                </div>

                <span class="nc-skills-count">
                    {{ $skills->count() }} <span data-language-ar="مهارة" data-language-en="SKILLS">مهارة</span>
                </span>
            </div>


            <div class="nc-skills-filters" role="group" aria-label="Filter skills">
                <button type="button" class="is-active" data-skills-filter="all"
                        data-language-ar="الكل" data-language-en="All">الكل</button>

                @foreach($allCategories as $category)
                    <button type="button"
                            data-skills-filter="{{ \Illuminate\Support\Str::slug($category) }}">
                        {{ str_replace('_', ' ', $category) }}
                    </button>
                @endforeach
            </div>


            <div class="nc-skills-grid" id="nc-skills-grid">

                @forelse($skills as $skill)
                    <article class="nc-skill-card"
                             data-skills-item
                             data-skills-category="{{ \Illuminate\Support\Str::slug($skill->category ?: 'other') }}">

                        <div class="nc-skill-card-top">
                           
                            <div class="nc-skill-icon"
                                style="--item-color: {{ $technologyColors[$skill->name_en] ?? '#22D3EE' }}">

                                @php
                                    $skillIconPath = 'assets/icons/skills/' . $skill->slug . '.svg';
                                    $skillIconFile = public_path($skillIconPath);
                                @endphp

                                @if(file_exists($skillIconFile))
                                    <img
                                        src="{{ asset($skillIconPath) }}"
                                        alt=""
                                        aria-hidden="true"
                                        width="35"
                                        height="35"
                                        style="width:33px;height:33px;object-fit:contain"
                                    >
                                @else
                                    <i class="{{ $skill->icon ?: 'fa-solid fa-code' }}" aria-hidden="true"></i>
                                @endif

                            </div>


                            @if($skill->is_featured)
                                <span class="nc-skill-featured">
                                    <i class="fa-solid fa-star"></i>
                                    <span data-language-ar="مميزة" data-language-en="Featured">مميزة</span>
                                </span>
                            @endif
                        </div>

                        <h3>{{ $skill->name_en }}</h3>

                        @if($skill->name_ar)
                            <p class="nc-skill-name-ar">{{ $skill->name_ar }}</p>
                        @endif

                        <div class="nc-skill-progress">
                            <div class="nc-skill-progress-info">
                                <span data-language-ar="مستوى الإتقان" data-language-en="Proficiency">مستوى الإتقان</span>
                                <strong>{{ $skill->proficiency }}%</strong>
                            </div>

                            <div class="nc-skill-progress-track">
                                <span style="width: {{ min(100, max(0, (int) $skill->proficiency)) }}%"></span>
                            </div>
                        </div>

                    </article>
                @empty
                    <div class="nc-skills-empty">
                        <i class="fa-solid fa-layer-group"></i>
                        <h3 data-language-ar="لا توجد مهارات حالياً" data-language-en="No skills available yet">
                            لا توجد مهارات حالياً
                        </h3>
                        <p data-language-ar="ستظهر المهارات هنا عند إضافتها من لوحة التحكم."
                           data-language-en="Skills will appear here once added from the control panel.">
                            ستظهر المهارات هنا عند إضافتها من لوحة التحكم.
                        </p>
                    </div>
                @endforelse

            </div>

            <p class="nc-skills-no-results" id="nc-skills-no-results" hidden
               data-language-ar="لا توجد عناصر في هذا التصنيف."
               data-language-en="There are no items in this category.">
                لا توجد عناصر في هذا التصنيف.
            </p>


            {{-- TOOLS --}}
            <div class="nc-tools-section">

                <div class="nc-skills-section-heading">
                    <div>
                        <span class="nc-skills-section-kicker">02 / DEVELOPMENT ENVIRONMENT</span>
                        <h2 data-language-ar="البرامج والأدوات" data-language-en="Software & Tools">
                            البرامج والأدوات
                        </h2>
                        <p data-language-ar="البرامج والتطبيقات التي أعتمد عليها في بيئة عملي."
                           data-language-en="The software and applications I rely on in my workflow.">
                            البرامج والتطبيقات التي أعتمد عليها في بيئة عملي.
                        </p>
                    </div>

                    <span class="nc-skills-count">
                        {{ count($tools) }} <span data-language-ar="أداة" data-language-en="TOOLS">أداة</span>
                    </span>
                </div>


                <div class="nc-tools-grid">

                    @forelse($tools as $tool)
                        <article class="nc-tool-card"
                                 data-skills-item
                                 data-skills-category="{{ \Illuminate\Support\Str::slug($tool['category']) }}">

                         
                                <div class="nc-tool-icon"
                                    style="--item-color: {{ $technologyColors[$tool['name_en']] ?? '#22D3EE' }}">

                                    @if(!empty($tool['logo']) && file_exists(public_path('assets/icons/tools/' . $tool['logo'] . '.svg')))
                                        <img
                                            src="{{ asset('assets/icons/tools/' . $tool['logo'] . '.svg') }}"
                                            alt=""
                                            aria-hidden="true"
                                            width="30"
                                            height="30"
                                            style="width:30px;height:30px;object-fit:contain"
                                        >
                                    @else
                                        <i class="{{ $tool['icon'] }}" aria-hidden="true"></i>
                                    @endif

                                </div>


                            <div class="nc-tool-info">
                                <h3>{{ $tool['name_en'] }}</h3>

                                <p data-language-ar="{{ $tool['description_ar'] }}"
                                   data-language-en="{{ $tool['description_en'] }}">
                                    {{ $tool['description_ar'] }}
                                </p>

                                <span class="nc-tool-category">
                                    {{ str_replace('_', ' ', $tool['category']) }}
                                </span>
                            </div>

                        </article>
                    @empty
                        <p data-language-ar="لا توجد أدوات مضافة حالياً."
                           data-language-en="No tools have been added yet.">
                            لا توجد أدوات مضافة حالياً.
                        </p>
                    @endforelse

                </div>

            </div>


            {{-- BOTTOM CTA --}}
            <div class="nc-skills-bottom-cta">
                <div>
                    <span data-language-ar="التعلم رحلة مستمرة" data-language-en="LEARNING NEVER STOPS">
                        التعلم رحلة مستمرة
                    </span>
                    <h2 data-language-ar="دائماً هناك شيء جديد لنتعلمه."
                        data-language-en="There is always something new to learn.">
                        دائماً هناك شيء جديد لنتعلمه.
                    </h2>
                </div>

                <a href="{{ route('home') }}#contact" class="nc-button nc-button-primary">
                    <span data-language-ar="لنتواصل" data-language-en="Let's Connect">لنتواصل</span>
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
            </div>

        </div>
    </section>



</div>

@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('[data-skills-filter]');
    const items = document.querySelectorAll('[data-skills-item]');
    const emptyMessage = document.getElementById('nc-skills-no-results');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            const selected = button.dataset.skillsFilter;
            let visible = 0;

            filterButtons.forEach(item => {
                const active = item === button;
                item.classList.toggle('is-active', active);
                item.setAttribute('aria-pressed', String(active));
            });

            items.forEach(item => {
                const matches = selected === 'all' ||
                    item.dataset.skillsCategory === selected;

                item.hidden = !matches;

                if (matches) visible++;
            });

            if (emptyMessage) {
                emptyMessage.hidden = visible > 0;
            }
        });
    });
});
</script>
@endpush