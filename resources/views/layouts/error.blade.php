<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#080F1C">

    <title>NASCODE | Error</title>

    <script>
        (() => {
            const root = document.documentElement;

            try {
                const theme = localStorage.getItem('nascode-public-theme');
                const language = localStorage.getItem('nascode-public-language');

                root.dataset.theme = theme === 'light' ? 'light' : 'dark';
                root.lang = language === 'en' ? 'en' : 'ar';
                root.dir = language === 'en' ? 'ltr' : 'rtl';
            } catch (error) {
                root.dataset.theme = 'dark';
                root.lang = 'ar';
                root.dir = 'rtl';
            }
        })();
    </script>

    @vite(['resources/css/public.css'])
</head>

<body>
    @yield('content')

    <script>
        (() => {
            const root = document.documentElement;
            const language = root.lang === 'en' ? 'en' : 'ar';

            document.querySelectorAll('[data-language-ar][data-language-en]')
                .forEach(element => {
                    element.textContent = element.dataset[
                        `language${language === 'ar' ? 'Ar' : 'En'}`
                    ];
                });

            const pageTitle = document.querySelector('[data-error-page-title]');

            if (pageTitle) {
                document.title = `NASCODE | ${pageTitle.textContent.trim()}`;
            }
        })();
    </script>
</body>
</html>
