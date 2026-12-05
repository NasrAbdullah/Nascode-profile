
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="@yield('description', 'NASCODE - Premium Technology & Software Solutions')">
    <meta name="theme-color" content="#080F1C">

    <title>@yield('title', 'NASCODE | Technology & Software Solutions')</title>

    {{-- Local Font Awesome --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">

    {{-- Public Website Assets --}}
    @vite([
        'resources/css/public.css',
        'resources/js/public.js'
    ])

    {{-- Apply saved preferences before displaying the page --}}
    <script>
        (() => {
            try {
                const theme = localStorage.getItem('nascode-public-theme');
                const language = localStorage.getItem('nascode-public-language');

                document.documentElement.dataset.theme =
                    theme === 'light' ? 'light' : 'dark';

                document.documentElement.lang =
                    language === 'en' ? 'en' : 'ar';

                document.documentElement.dir =
                    language === 'en' ? 'ltr' : 'rtl';
            } catch (error) {
                document.documentElement.dataset.theme = 'dark';
            }
        })();
    </script>

    @stack('styles')
</head>

<body class="nc-body">

    <div id="nc-site">

        @include('layouts.partials.header')

        <main>
            @yield('content')
        </main>

        @include('layouts.partials.footer')

    </div>

    @stack('scripts')

</body>
</html>
