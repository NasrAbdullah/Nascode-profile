
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Login | NASCODE</title>

    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center overflow-hidden bg-[#080F1D] px-5 py-10 text-white">

    <div class="pointer-events-none fixed -left-40 -top-40 h-96 w-96 rounded-full bg-cyan-500/10 blur-[120px]"></div>
    <div class="pointer-events-none fixed -bottom-40 -right-40 h-96 w-96 rounded-full bg-blue-500/10 blur-[120px]"></div>

    <main class="relative z-10 w-full max-w-md">

        <div class="mb-8 text-center">

            <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-300 to-blue-500 text-3xl font-black text-[#07111F] shadow-xl shadow-cyan-500/20">
                N
            </div>

            <h1 class="text-3xl font-black tracking-wider">NASCODE</h1>

            <p class="mt-2 text-xs font-semibold tracking-[4px] text-cyan-400">
                CONTROL CENTER
            </p>

        </div>

        <div class="rounded-3xl border border-white/[0.08] bg-[#101B2D]/95 p-7 shadow-2xl shadow-black/30 sm:p-9">

            <div class="mb-8">
                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-400/10 text-xl text-cyan-400">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <h2 class="text-2xl font-bold">Welcome Back</h2>

                <p class="mt-2 text-sm text-slate-500">
                    Sign in to access your administration dashboard.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-400/20 bg-rose-400/10 p-4 text-sm text-rose-300">
                    <i class="fa-solid fa-circle-exclamation ml-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-300">
                        Email Address
                    </label>

                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@example.com"
                            autocomplete="username"
                            required
                            autofocus
                            class="w-full rounded-xl border border-white/10 bg-[#080F1D] py-3.5 pl-11 pr-4 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-cyan-400/60 focus:ring-2 focus:ring-cyan-400/10"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-300">
                        Password
                    </label>

                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-500"></i>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                            class="w-full rounded-xl border border-white/10 bg-[#080F1D] py-3.5 pl-11 pr-4 text-sm text-white outline-none transition placeholder:text-slate-600 focus:border-cyan-400/60 focus:ring-2 focus:ring-cyan-400/10"
                        >
                    </div>
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-400">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="h-4 w-4 rounded border-white/20 bg-[#080F1D] accent-cyan-400"
                    >
                    Remember me
                </label>

                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-cyan-400 to-blue-500 py-3.5 text-sm font-bold text-[#07111F] shadow-lg shadow-cyan-500/10 transition hover:-translate-y-0.5 hover:shadow-cyan-500/20"
                >
                    Sign In
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>

            <div class="mt-7 border-t border-white/[0.06] pt-6 text-center">
                <p class="text-xs text-slate-600">
                    <i class="fa-solid fa-lock ml-1"></i>
                    Authorized administrator access only
                </p>
            </div>

        </div>

        <p class="mt-7 text-center text-xs text-slate-600">
            © {{ date('Y') }} NASCODE. All rights reserved.
        </p>

    </main>

</body>
</html>
