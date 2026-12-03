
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

    const translations = {
        ar: {
            nav_home: 'الرئيسية',
            nav_about: 'من نحن',
            nav_services: 'خدماتنا',
            nav_projects: 'مشاريعنا',
            nav_skills: 'التقنيات',
            nav_contact: 'تواصل معنا',
            hero_badge: 'نحو مستقبل رقمي أكثر ذكاءً',
            hero_title: 'نحوّل أفكارك إلى',
            hero_highlight: 'حلول رقمية استثنائية',
            hero_description: 'نصمم ونطوّر مواقع الويب والأنظمة البرمجية والحلول التقنية التي تجمع بين الإبداع والأداء والجودة.',
            hero_primary: 'اكتشف مشاريعنا',
            hero_secondary: 'تواصل معنا',
            scroll_text: 'اكتشف المزيد'
        },

        en: {
            nav_home: 'Home',
            nav_about: 'About',
            nav_services: 'Services',
            nav_projects: 'Projects',
            nav_skills: 'Technologies',
            nav_contact: 'Contact',
            hero_badge: 'Building a Smarter Digital Future',
            hero_title: 'Turning Your Ideas Into',
            hero_highlight: 'Exceptional Digital Solutions',
            hero_description: 'We design and develop websites, software systems, and technology solutions where creativity meets performance and quality.',
            hero_primary: 'Explore Projects',
            hero_secondary: 'Get in Touch',
            scroll_text: 'Discover More'
        }
    };

    function applyLanguage(language) {
        const currentLanguage = language === 'en' ? 'en' : 'ar';

        root.lang = currentLanguage;
        root.dir = currentLanguage === 'ar' ? 'rtl' : 'ltr';

        document.querySelectorAll('[data-i18n]').forEach(element => {
            const key = element.dataset.i18n;

            if (translations[currentLanguage][key]) {
                element.textContent = translations[currentLanguage][key];
            }
        });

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

        localStorage.setItem('nascode-public-language', currentLanguage);
    }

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

        localStorage.setItem('nascode-public-theme', currentTheme);
    }

    const savedLanguage = localStorage.getItem('nascode-public-language') || 'ar';
    const savedTheme = localStorage.getItem('nascode-public-theme') || 'dark';

    applyLanguage(savedLanguage);
    applyTheme(savedTheme);

    languageButton?.addEventListener('click', () => {
        const nextLanguage = root.lang === 'ar' ? 'en' : 'ar';
        applyLanguage(nextLanguage);
    });

    themeButton?.addEventListener('click', () => {
        const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme);
    });

    menuButton?.addEventListener('click', () => {
        const isOpen = navigation?.classList.toggle('is-open');

        menuButton.setAttribute('aria-expanded', String(Boolean(isOpen)));
    });

    navigation?.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navigation.classList.remove('is-open');
            menuButton?.setAttribute('aria-expanded', 'false');
        });
    });
});
