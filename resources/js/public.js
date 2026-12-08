
/* =========================================
   NASCODE PUBLIC WEBSITE
   Language & Theme Controller
========================================= */

document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;

    const languageButton = document.getElementById('nc-language-toggle');
    const themeButton = document.getElementById('nc-theme-toggle');
    const menuButton = document.getElementById('nc-menu-toggle');
    const navigation = document.getElementById('nc-navigation');

    /* =========================================
       TRANSLATIONS
    ========================================= */

    const translations = {
        ar: {
            nav_home: 'الرئيسية',
            nav_about: 'من نحن',
            nav_services: 'خدماتنا',
            nav_projects: 'مشاريعنا',
            nav_skills: 'التقنيات',
            nav_contact: 'تواصل معنا',

            footer_tagline: 'نبني حلولاً رقمية تجمع بين الإبداع والجودة والتقنية.',
            footer_navigation: 'روابط سريعة',
            footer_social: 'تابعنا',
            footer_home: 'الرئيسية',
            footer_projects: 'المشاريع',
            footer_skills: 'التقنيات',
            footer_contact: 'تواصل معنا',
            footer_rights: 'جميع الحقوق محفوظة.',

            hero_note: 'نصمم. نطوّر. نبتكر.',
            hero_badge: 'نحو مستقبل رقمي أكثر ذكاءً',
            hero_title: 'نحوّل أفكارك إلى',
            hero_highlight: 'حلول رقمية استثنائية',
            hero_description: 'نصمم ونطوّر مواقع الويب والأنظمة البرمجية والحلول التقنية التي تجمع بين الإبداع والأداء والجودة.',
            hero_primary: 'اكتشف مشاريعنا',
            hero_secondary: 'تواصل معنا',
            scroll_text: 'اكتشف المزيد',

            /* ABOUT */
            about_eyebrow: '01 / من نحن',
            about_heading: 'التقنية تبدأ بفكرة،',
            about_highlight: 'والتميّز يصنع الفرق.',
            about_intro: 'نتعامل مع التقنية باعتبارها وسيلة لبناء حلول عملية تصنع قيمة حقيقية.',
            about_founder: 'المؤسس والمطور',
            about_story_label: 'قصتي ورؤيتي',
            about_profile_status: 'نبني المستقبل الرقمي',

            about_value_one_title: 'الابتكار',
            about_value_one_desc: 'نحول الأفكار إلى حلول تقنية ذكية وعملية.',

            about_value_two_title: 'الجودة',
            about_value_two_desc: 'نهتم بالتفاصيل والأداء وتجربة الاستخدام.',

            about_value_three_title: 'التطور المستمر',
            about_value_three_desc: 'نتعلم باستمرار ونطور حلولنا لمواكبة المستقبل.',

            /* SERVICES */
            services_eyebrow: '02 / خدماتنا',
            services_heading: 'حلول تقنية تصنع',
            services_highlight: 'فرقاً حقيقياً',
            services_intro: 'نقدم خدمات تقنية متكاملة تساعدك على تحويل أفكارك إلى منتجات رقمية عملية واحترافية.',
            services_learn_more: 'اكتشف الخدمة',
            services_empty: 'نعمل على تجهيز خدماتنا، ترقبوا المزيد قريباً.',
            services_bottom_note: 'كل فكرة تستحق حلاً تقنياً مميزاً.',
            services_contact: 'لنتحدث عن مشروعك',

            /* PROJECTS */
            projects_eyebrow: '03 / أعمالنا المختارة',
            projects_heading: 'مشاريع تعكس',
            projects_highlight: 'رؤيتنا التقنية',
            projects_intro: 'مجموعة من الأعمال والحلول الرقمية التي نحول بها الأفكار إلى واقع.',
            projects_total_label: 'مشروع منشور',
            projects_filter_all: 'جميع المشاريع',
            projects_showing: 'عرض',
            projects_of: 'من',
            projects_featured: 'مشروع مميز',
            projects_live: 'معاينة المشروع',
            projects_source: 'الكود المصدري',
            projects_empty_title: 'المشاريع قيد التجهيز',
            projects_empty_description: 'نعمل على تجهيز معرض أعمالنا. ترقبوا مشاريعنا القادمة.',
            projects_bottom_note: 'كل مشروع هو خطوة جديدة نحو الابتكار.',
            projects_contact: 'هل لديك فكرة؟ لنتحدث',


            /* CONTACT */
            contact_eyebrow: '06 / تواصل معنا',
            contact_heading: 'لديك فكرة؟',
            contact_highlight: 'لنبنِها معاً.',
            contact_intro: 'أخبرنا عن مشروعك أو فكرتك، وسنكون سعداء بالتواصل معك.',
            contact_info_label: 'معلومات التواصل',
            contact_info_heading: 'دعنا نبدأ محادثة جديدة.',
            contact_info_description: 'اختر وسيلة التواصل المناسبة لك، أو أرسل رسالتك من النموذج.',
            contact_email_label: 'البريد الإلكتروني',
            contact_phone_label: 'الهاتف',
            contact_whatsapp_label: 'واتساب',
            contact_location_label: 'الموقع',
            contact_follow: 'تابعنا عبر',
            contact_form_label: 'أرسل رسالة',
            contact_form_heading: 'أخبرنا عن فكرتك.',
            contact_success: 'تم إرسال رسالتك بنجاح. شكراً لتواصلك معنا!',
            contact_saved_email_failed: 'تم حفظ رسالتك، لكن تعذّر إرسال إشعار البريد حالياً. رسالتك محفوظة لدينا.',
            contact_sending: 'جارٍ إرسال الرسالة...',
            contact_network_error: 'تعذر الاتصال بالخادم. لم نتمكن من تأكيد وصول رسالتك.',
            contact_send_error: 'حدث خطأ أثناء معالجة الرسالة. لم نتمكن من تأكيد إرسالها.',
            
            contact_validation_error: 'يرجى مراجعة البيانات المدخلة والمحاولة مرة أخرى.',
            contact_name: 'الاسم الكامل',
            contact_email: 'البريد الإلكتروني',
            contact_subject: 'موضوع الرسالة',
            contact_message: 'تفاصيل الرسالة',
            contact_name_placeholder: 'اكتب اسمك',
            contact_email_placeholder: 'example@email.com',
            contact_subject_placeholder: 'ما موضوع رسالتك؟',
            contact_message_placeholder: 'اكتب تفاصيل فكرتك هنا...',
            contact_submit: 'إرسال الرسالة',
            contact_privacy: 'بياناتك تستخدم للرد على رسالتك فقط.',

            contact_hero_line1: 'لِنَبْنِ',
            contact_hero_line2: 'شَيْئًا',
            contact_hero_line3: 'عَظِيمًا.',

        },

        en: {
            nav_home: 'Home',
            nav_about: 'About',
            nav_services: 'Services',
            nav_projects: 'Projects',
            nav_skills: 'Technologies',
            nav_contact: 'Contact',

            footer_tagline: 'Building digital solutions where creativity meets quality and technology.',
            footer_navigation: 'Quick Links',
            footer_social: 'Follow Us',
            footer_home: 'Home',
            footer_projects: 'Projects',
            footer_skills: 'Technologies',
            footer_contact: 'Contact',
            footer_rights: 'All rights reserved.',

            hero_note: 'DESIGN. DEVELOP. INNOVATE.',
            hero_badge: 'Building a Smarter Digital Future',
            hero_title: 'Turning Your Ideas Into',
            hero_highlight: 'Exceptional Digital Solutions',
            hero_description: 'We design and develop websites, software systems, and technology solutions where creativity meets performance and quality.',
            hero_primary: 'Explore Projects',
            hero_secondary: 'Get in Touch',
            scroll_text: 'Discover More',

            /* ABOUT */
            about_eyebrow: '01 / ABOUT US',
            about_heading: 'Technology Begins with an Idea,',
            about_highlight: 'Excellence Makes the Difference.',
            about_intro: 'We see technology as a way to build practical solutions that deliver real value.',
            about_founder: 'FOUNDER & DEVELOPER',
            about_story_label: 'MY STORY & VISION',
            about_profile_status: 'Building the Digital Future',

            about_value_one_title: 'Innovation',
            about_value_one_desc: 'Turning ideas into smart and practical technology solutions.',

            about_value_two_title: 'Quality',
            about_value_two_desc: 'We care about details, performance, and user experience.',

            about_value_three_title: 'Continuous Growth',
            about_value_three_desc: 'We keep learning and improving our solutions for the future.',


            /* SERVICES */
            services_eyebrow: '02 / OUR SERVICES',
            services_heading: 'Technology Solutions That Make',
            services_highlight: 'A Real Difference',
            services_intro: 'We provide integrated technology services that turn your ideas into practical, professional digital products.',
            services_learn_more: 'Explore Service',
            services_empty: 'We are preparing our services. Stay tuned.',
            services_bottom_note: 'Every idea deserves an exceptional technology solution.',
            services_contact: 'Let’s Discuss Your Project',


            /* PROJECTS */
            projects_eyebrow: '03 / SELECTED PROJECTS',
            projects_heading: 'Projects That Reflect',
            projects_highlight: 'Our Technology Vision',
            projects_intro: 'A collection of digital products and solutions turning ideas into reality.',
            projects_total_label: 'Published Projects',
            projects_filter_all: 'All Projects',
            projects_showing: 'Showing',
            projects_of: 'of',
            projects_featured: 'FEATURED PROJECT',
            projects_live: 'Live Preview',
            projects_source: 'Source Code',
            projects_empty_title: 'Projects Are Coming Soon',
            projects_empty_description: 'We are preparing our portfolio. Stay tuned for upcoming projects.',
            projects_bottom_note: 'Every project is another step toward innovation.',
            projects_contact: 'Have an idea? Let’s talk',


            /* CONTACT */
            contact_eyebrow: '06 / CONTACT',
            contact_heading: 'Have an idea?',
            contact_highlight: 'Let’s build it together.',
            contact_intro: 'Tell us about your project or idea. We would be happy to hear from you.',
            contact_info_label: 'CONTACT INFORMATION',
            contact_info_heading: 'Let’s start a new conversation.',
            contact_info_description: 'Choose your preferred contact method or send us a message using the form.',
            contact_email_label: 'Email Address',
            contact_phone_label: 'Phone',
            contact_whatsapp_label: 'WhatsApp',
            contact_location_label: 'Location',
            contact_follow: 'FOLLOW US',
            contact_form_label: 'SEND A MESSAGE',
            contact_form_heading: 'Tell us about your idea.',
            contact_success: 'Your message has been sent successfully. Thank you for reaching out!',
            contact_sending: 'Sending your message...',
            contact_network_error: 'Could not connect to the server. We could not confirm that your message was received.',
            contact_send_error: 'An error occurred while processing your message. We could not confirm its submission.',
            contact_saved_email_failed: 'Your message was saved, but the email notification could not be sent. Your message is safely stored.',
            contact_validation_error: 'Please review the information you entered and try again.',
            contact_name: 'Full Name',
            contact_email: 'Email Address',
            contact_subject: 'Subject',
            contact_message: 'Message Details',
            contact_name_placeholder: 'Enter your name',
            contact_email_placeholder: 'example@email.com',
            contact_subject_placeholder: 'What is your message about?',
            contact_message_placeholder: 'Tell us about your idea...',
            contact_submit: 'Send Message',
            contact_privacy: 'Your information is only used to respond to your message.',

            contact_hero_line1: "LET'S BUILD",
            contact_hero_line2: 'SOMETHING',
            contact_hero_line3: 'GREAT.',

        }
    };

    /* =========================================
       LANGUAGE CONTROLLER
    ========================================= */

    function applyLanguage(language) {
        const currentLanguage = language === 'en' ? 'en' : 'ar';

        root.lang = currentLanguage;
        root.dir = currentLanguage === 'ar' ? 'rtl' : 'ltr';

        // Translate normal elements
        document.querySelectorAll('[data-i18n]').forEach(element => {
            const key = element.dataset.i18n;
            const translation = translations[currentLanguage][key];

            if (translation !== undefined) {
                element.textContent = translation;
            }
        });

        // Translate generic bilingual elements
        document.querySelectorAll('[data-language-ar][data-language-en]').forEach(element => {
            const arabicText = element.dataset.languageAr;
            const englishText = element.dataset.languageEn;

            element.textContent = currentLanguage === 'ar'
                ? arabicText
                : englishText;

            element.dir = currentLanguage === 'ar' ? 'rtl' : 'ltr';
        });

        // Translate About dynamic profile data
        document.querySelectorAll('[data-about-ar][data-about-en]').forEach(element => {
            element.textContent = currentLanguage === 'ar'
                ? element.dataset.aboutAr
                : element.dataset.aboutEn;

            element.dir = currentLanguage === 'ar' ? 'rtl' : 'ltr';
        });

        // Translate dynamic services from database
        document.querySelectorAll('[data-service-ar][data-service-en]').forEach(element => {
            element.textContent = currentLanguage === 'ar'
                ? element.dataset.serviceAr
                : element.dataset.serviceEn;

            element.dir = currentLanguage === 'ar' ? 'rtl' : 'ltr';
        });

        // Translate dynamic project titles and descriptions
        document.querySelectorAll('[data-project-ar][data-project-en]').forEach(element => {
            const arabicText = element.dataset.projectAr;
            const englishText = element.dataset.projectEn;

            element.textContent = currentLanguage === 'ar'
                ? (arabicText || englishText)
                : (englishText || arabicText);

            element.dir = currentLanguage === 'ar' ? 'rtl' : 'ltr';
        });

        // Translate project categories
        document.querySelectorAll('[data-project-category-ar][data-project-category-en]').forEach(element => {
            element.textContent = currentLanguage === 'ar'
                ? element.dataset.projectCategoryAr
                : element.dataset.projectCategoryEn;

            element.dir = currentLanguage === 'ar' ? 'rtl' : 'ltr';
        });

        // Translate project technologies
        document.querySelectorAll('[data-project-skill-ar][data-project-skill-en]').forEach(element => {
            element.textContent = currentLanguage === 'ar'
                ? (element.dataset.projectSkillAr || element.dataset.projectSkillEn)
                : (element.dataset.projectSkillEn || element.dataset.projectSkillAr);
        });

        // Translate project status
        document.querySelectorAll('[data-project-status]').forEach(element => {
            const status = element.dataset.projectStatus;

            const statusLabels = {
                ar: {
                    completed: 'مكتمل',
                    in_progress: 'قيد التطوير',
                    planned: 'مخطط له'
                },
                en: {
                    completed: 'Completed',
                    in_progress: 'In Progress',
                    planned: 'Planned'
                }
            };

            element.textContent = statusLabels[currentLanguage][status] || status;
        });

        // Translate input placeholders
        document.querySelectorAll('[data-i18n-placeholder]').forEach(element => {
            const key = element.dataset.i18nPlaceholder;
            const translation = translations[currentLanguage][key];

            if (translation !== undefined) {
                element.placeholder = translation;
            }
        });

        // Update language button
        if (languageButton) {
            languageButton.textContent =
                currentLanguage === 'ar' ? 'EN' : 'AR';

            languageButton.setAttribute(
                'aria-label',
                currentLanguage === 'ar'
                    ? 'Switch to English'
                    : 'التبديل إلى العربية'
            );
        }

        localStorage.setItem(
            'nascode-public-language',
            currentLanguage
        );
    }

    /* =========================================
       THEME CONTROLLER
    ========================================= */

    function applyTheme(theme) {
        const currentTheme = theme === 'light' ? 'light' : 'dark';

        root.dataset.theme = currentTheme;

        if (themeButton) {
            themeButton.innerHTML = currentTheme === 'dark'
                ? '<i class="fa-solid fa-sun"></i>'
                : '<i class="fa-solid fa-moon"></i>';

            themeButton.setAttribute(
                'aria-label',
                currentTheme === 'dark'
                    ? 'Switch to light mode'
                    : 'Switch to dark mode'
            );
        }

        localStorage.setItem(
            'nascode-public-theme',
            currentTheme
        );
    }
/* =========================================
   CONTACT FORMS - SHARED AJAX SUBMISSION
========================================= */

const contactForms = document.querySelectorAll(
    'form.nc-contact-form, form.nc-contact__form'
);

contactForms.forEach((contactForm) => {
    const submitButton = contactForm.querySelector('[type="submit"]');

    if (!submitButton) return;

    const submitLabel = submitButton.querySelector(
        '[data-i18n="contact_submit"]'
    );

    const isHomeForm = contactForm.classList.contains('nc-contact__form');

    const alertBaseClass = isHomeForm
        ? 'nc-contact__alert'
        : 'nc-contact-alert';

    const feedback = document.createElement('div');
    feedback.setAttribute('aria-live', 'polite');
    feedback.setAttribute('aria-atomic', 'true');

    contactForm.insertAdjacentElement('beforebegin', feedback);

    function showContactFeedback(type, key) {
        const language = root.lang === 'en' ? 'en' : 'ar';

        const states = {
            sent: {
                icon: 'fa-circle-check',
                modifier: isHomeForm ? '--success' : '--success'
            },
            saved_email_failed: {
                icon: 'fa-circle-exclamation',
                modifier: isHomeForm ? '--error' : '--error'
            },
            error: {
                icon: 'fa-circle-exclamation',
                modifier: isHomeForm ? '--error' : '--error'
            }
        };

        const state = states[type] || states.error;

        const alert = document.createElement('div');
        alert.className = `${alertBaseClass} ${alertBaseClass}${state.modifier}`;

        alert.setAttribute(
            'role',
            type === 'sent' ? 'status' : 'alert'
        );

        const icon = document.createElement('i');
        icon.className = `fa-solid ${state.icon}`;
        icon.setAttribute('aria-hidden', 'true');

        const message = document.createElement('span');
        message.dataset.i18n = key;
        message.textContent =
            translations[language][key] || '';

        alert.append(icon, message);
        feedback.replaceChildren(alert);
    }

    contactForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (submitButton.disabled) return;

        submitButton.disabled = true;
        feedback.replaceChildren();

        if (submitLabel) {
            submitLabel.textContent =
                translations[root.lang]?.contact_sending || 'Sending...';
        }

        try {
            const response = await fetch(contactForm.action, {
                method: 'POST',
                body: new FormData(contactForm),
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json().catch(() => null);

            if (
                response.status === 202 &&
                data?.status === 'saved_email_failed'
            ) {
                showContactFeedback(
                    'saved_email_failed',
                    'contact_saved_email_failed'
                );

                contactForm.reset();
                return;
            }

            if (response.ok && data?.status === 'sent') {
                showContactFeedback('sent', 'contact_success');
                contactForm.reset();
                return;
            }

            if (response.status === 422) {
                showContactFeedback(
                    'error',
                    'contact_validation_error'
                );

                const firstError = Object.keys(data?.errors || {})[0];
                const field = firstError
                    ? contactForm.elements.namedItem(firstError)
                    : null;

                if (field && typeof field.focus === 'function') {
                    field.focus();
                }

                return;
            }

            showContactFeedback('error', 'contact_send_error');

        } catch (error) {
            console.error('Contact form submission failed:', error);

            showContactFeedback('error', 'contact_network_error');

        } finally {
            submitButton.disabled = false;

            if (submitLabel) {
                submitLabel.textContent =
                    translations[root.lang]?.contact_submit || 'Send message';
            }
        }
    });
});
/* =========================================
       INITIAL SETTINGS
    ========================================= */

    const savedLanguage =
        localStorage.getItem('nascode-public-language') || 'ar';

    const savedTheme =
        localStorage.getItem('nascode-public-theme') || 'dark';

    applyLanguage(savedLanguage);
    applyTheme(savedTheme);

    /* =========================================
       LANGUAGE BUTTON
    ========================================= */

    languageButton?.addEventListener('click', () => {
        const nextLanguage = root.lang === 'ar' ? 'en' : 'ar';

        applyLanguage(nextLanguage);
    });

    /* =========================================
       THEME BUTTON
    ========================================= */

    themeButton?.addEventListener('click', () => {
        const nextTheme =
            root.dataset.theme === 'dark' ? 'light' : 'dark';

        applyTheme(nextTheme);
    });

    /* =========================================
       MOBILE NAVIGATION
    ========================================= */

    function closeMobileMenu() {
        if (!navigation || !menuButton) return;

        navigation.classList.remove('is-open');

        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute(
            'aria-label',
            root.lang === 'ar' ? 'فتح القائمة' : 'Open menu'
        );

        menuButton.innerHTML = '<i class="fa-solid fa-bars" aria-hidden="true"></i>';
    }

    function toggleMobileMenu() {
        if (!navigation || !menuButton) return;

        const isOpen = navigation.classList.toggle('is-open');

        menuButton.setAttribute('aria-expanded', String(isOpen));

        menuButton.setAttribute(
            'aria-label',
            isOpen
                ? (root.lang === 'ar' ? 'إغلاق القائمة' : 'Close menu')
                : (root.lang === 'ar' ? 'فتح القائمة' : 'Open menu')
        );

        menuButton.innerHTML = isOpen
            ? '<i class="fa-solid fa-xmark" aria-hidden="true"></i>'
            : '<i class="fa-solid fa-bars" aria-hidden="true"></i>';
    }

    menuButton?.addEventListener('click', toggleMobileMenu);

    navigation?.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeMobileMenu();
        }
    });

    document.addEventListener('click', event => {
        if (
            navigation?.classList.contains('is-open') &&
            !navigation.contains(event.target) &&
            !menuButton?.contains(event.target)
        ) {
            closeMobileMenu();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 760) {
            closeMobileMenu();
        }
    });
    /* =========================================
        PROJECT CATEGORY FILTERS
    ========================================= */

        const projectFilters = document.querySelectorAll('[data-project-filter]');
        const projectItems = document.querySelectorAll('.nc-project-item');
        const projectVisibleCount = document.getElementById('nc-project-visible-count');

        projectFilters.forEach(filter => {
            filter.addEventListener('click', () => {
                const selectedCategory = filter.dataset.projectFilter;

                // Update active filter
                projectFilters.forEach(button => {
                    const isActive = button === filter;

                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-pressed', String(isActive));
                });

                // Filter projects
                let visibleCount = 0;

                projectItems.forEach(project => {
                    const projectCategory = project.dataset.projectCategory;

                    const shouldShow =
                        selectedCategory === 'all' ||
                        projectCategory === selectedCategory;

                    project.classList.toggle('is-filtered-out', !shouldShow);

                    if (shouldShow) {
                        visibleCount++;
                    }
                });

                // Update visible projects counter
                if (projectVisibleCount) {
                    projectVisibleCount.textContent = visibleCount;
                }
            });
        });
});

