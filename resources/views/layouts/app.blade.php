@php
    $isRtl = app()->getLocale() === 'ar';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('shop.brand'))</title>

    @if ($isRtl)
        <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Tajawal', system-ui, sans-serif; }
        </style>
    @endif

    <script>
        (() => {
            const storageKey = 'serag-theme';
            const root = document.documentElement;
            const media = window.matchMedia('(prefers-color-scheme: dark)');

            const getPreferredTheme = () => {
                try {
                    return localStorage.getItem(storageKey) || (media.matches ? 'dark' : 'light');
                } catch (error) {
                    return media.matches ? 'dark' : 'light';
                }
            };

            const applyTheme = (theme) => {
                root.classList.toggle('dark', theme === 'dark');
                root.style.colorScheme = theme;
                root.dataset.theme = theme;
            };

            window.setAppTheme = (theme) => {
                try {
                    localStorage.setItem(storageKey, theme);
                } catch (error) {
                }
                applyTheme(theme);
            };

            window.toggleAppTheme = () => {
                const nextTheme = root.classList.contains('dark') ? 'light' : 'dark';
                window.setAppTheme(nextTheme);
            };

            applyTheme(getPreferredTheme());

            media.addEventListener('change', (event) => {
                try {
                    if (localStorage.getItem(storageKey)) {
                        return;
                    }
                } catch (error) {
                }
                applyTheme(event.matches ? 'dark' : 'light');
            });
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    @stack('styles')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div x-data="{ mobileOpen: false, userOpen: false }" class="flex min-h-screen flex-col">
        <nav class="app-header border-b border-slate-800 bg-slate-950 text-white shadow-lg">
            <div class="container">
                <div class="flex min-h-20 items-center justify-between gap-4 py-4">
                    <a class="inline-flex items-center gap-3 text-xl font-bold tracking-wide text-yellow-400" href="{{ route('home') }}">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-yellow-400/15 text-2xl text-yellow-300">
                            <i class="bi bi-shop"></i>
                        </span>
                        <span>{{ __('shop.brand') }}</span>
                    </a>

                    <button
                        type="button"
                        class="app-header-user inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-lg lg:hidden"
                        @click="mobileOpen = ! mobileOpen"
                        :aria-expanded="mobileOpen"
                        aria-label="{{ __('shop.a11y.toggle_nav') }}"
                    >
                        <i class="bi" :class="mobileOpen ? 'bi-x-lg' : 'bi-list'"></i>
                    </button>

                    <div class="hidden flex-1 items-center justify-between gap-6 lg:flex">
                        <div class="flex items-center gap-4">
                            <button type="button" class="theme-toggle" onclick="window.toggleAppTheme()" aria-label="Toggle dark mode">
                                <i class="bi bi-moon-stars-fill theme-icon-dark"></i>
                                <i class="bi bi-sun-fill theme-icon-light"></i>
                            </button>
                            <div class="app-header-chip inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-2 text-sm">
                                <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-yellow-400' : 'text-white/70 hover:text-white' }}">{{ __('shop.locale.en') }}</a>
                                <span class="text-white/30">|</span>
                                <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'font-bold text-yellow-400' : 'text-white/70 hover:text-white' }}">{{ __('shop.locale.ar') }}</a>
                            </div>
                            <a class="app-header-link text-sm font-medium text-white/80 hover:text-white" href="{{ route('home') }}">{{ __('shop.nav.home') }}</a>
                        </div>

                        <div class="flex items-center gap-3">
                            @auth
                                <a class="app-header-link inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-medium {{ request()->routeIs('profile.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:bg-white/5 hover:text-white' }}" href="{{ route('profile.show') }}">
                                    <i class="bi bi-person-circle"></i>
                                    <span>My Profile</span>
                                </a>
                                @if (!Auth::user()->isAdmin())
                                    <a class="app-header-link inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm text-white/80 hover:bg-white/5 hover:text-white" href="{{ route('cart.index') }}">
                                        <i class="bi bi-cart3"></i>
                                        <span>{{ __('shop.nav.cart') }}</span>
                                    </a>
                                @endif

                                @if (Auth::user()->isAdmin())
                                    <a class="app-header-link inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-medium text-yellow-300 hover:bg-yellow-400/10" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2"></i>
                                        <span>{{ __('shop.nav.dashboard') }}</span>
                                    </a>
                                    <a class="app-header-link inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-medium text-yellow-300 hover:bg-yellow-400/10" href="{{ route('admin.attributes') }}">
                                        <i class="bi bi-sliders"></i>
                                        <span>{{ __('shop.admin.attributes_tab') }}</span>
                                    </a>
                                @endif

                                @if (Auth::user()->isSuperAdmin())
                                    <a class="app-header-link inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-medium text-yellow-300 hover:bg-yellow-400/10" href="{{ route('super-admin.dashboard') }}">
                                        <i class="bi bi-shield-lock"></i>
                                        <span>{{ __('shop.admin.super_admin_nav') }}</span>
                                    </a>
                                @endif

                                <div class="relative" @click.outside="userOpen = false">
                                    <button type="button" class="app-header-user inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-2 text-sm hover:bg-white/10" @click="userOpen = ! userOpen">
                                        <img
                                            src="{{ Auth::user()->avatarUrl() }}"
                                            alt="{{ Auth::user()->name }}"
                                            class="h-8 w-8 rounded-full border border-white/10 object-cover"
                                            referrerpolicy="no-referrer-when-downgrade"
                                        >
                                        <span>{{ Auth::user()->name }}</span>
                                        <i class="bi bi-chevron-down text-xs transition" :class="userOpen ? 'rotate-180' : ''"></i>
                                    </button>
                                    <div x-cloak x-show="userOpen" x-transition class="app-header-dropdown absolute end-0 mt-2 w-52 rounded-2xl border border-slate-200 bg-white p-2 text-slate-800 shadow-2xl">
                                        <a class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('profile.show') }}">
                                            <img
                                                src="{{ Auth::user()->avatarUrl() }}"
                                                alt="{{ Auth::user()->name }}"
                                                class="h-8 w-8 rounded-full object-cover"
                                                referrerpolicy="no-referrer-when-downgrade"
                                            >
                                            <span>My profile</span>
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm text-red-600 hover:bg-red-50">
                                                <i class="bi bi-box-arrow-right"></i>
                                                <span>{{ __('shop.nav.logout') }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <a class="app-header-link inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm text-white/80 hover:bg-white/5 hover:text-white" href="{{ route('login') }}">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <span>{{ __('shop.nav.login') }}</span>
                                </a>
                                <a class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-yellow-300" href="{{ route('register') }}">
                                    <i class="bi bi-person-plus"></i>
                                    <span>{{ __('shop.nav.register') }}</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>

                <div x-cloak x-show="mobileOpen" x-transition class="app-mobile-panel space-y-4 border-t border-white/10 py-4 lg:hidden">
                    <button type="button" class="theme-toggle" onclick="window.toggleAppTheme()" aria-label="Toggle dark mode">
                        <i class="bi bi-moon-stars-fill theme-icon-dark"></i>
                        <i class="bi bi-sun-fill theme-icon-light"></i>
                    </button>
                    <div class="app-mobile-chip inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-2 text-sm">
                        <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-yellow-400' : 'text-white/70' }}">{{ __('shop.locale.en') }}</a>
                        <span class="text-white/30">|</span>
                        <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'font-bold text-yellow-400' : 'text-white/70' }}">{{ __('shop.locale.ar') }}</a>
                    </div>
                    <div class="flex flex-col gap-2 text-sm">
                        <a class="app-mobile-link rounded-2xl px-3 py-2 text-white/80 hover:bg-white/5 hover:text-white" href="{{ route('home') }}">{{ __('shop.nav.home') }}</a>
                        @auth
                            <a class="app-mobile-link {{ request()->routeIs('profile.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:bg-white/5 hover:text-white' }} rounded-2xl px-3 py-2" href="{{ route('profile.show') }}">My Profile</a>
                            @if (!Auth::user()->isAdmin())
                                <a class="app-mobile-link rounded-2xl px-3 py-2 text-white/80 hover:bg-white/5 hover:text-white" href="{{ route('cart.index') }}">{{ __('shop.nav.cart') }}</a>
                            @endif
                            @if (Auth::user()->isAdmin())
                                <a class="app-mobile-link rounded-2xl px-3 py-2 text-yellow-300 hover:bg-yellow-400/10" href="{{ route('admin.dashboard') }}">{{ __('shop.nav.dashboard') }}</a>
                                <a class="app-mobile-link rounded-2xl px-3 py-2 text-yellow-300 hover:bg-yellow-400/10" href="{{ route('admin.attributes') }}">{{ __('shop.admin.attributes_tab') }}</a>
                            @endif
                            @if (Auth::user()->isSuperAdmin())
                                <a class="app-mobile-link rounded-2xl px-3 py-2 text-yellow-300 hover:bg-yellow-400/10" href="{{ route('super-admin.dashboard') }}">{{ __('shop.admin.super_admin_nav') }}</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-2xl px-3 py-2 text-left text-red-300 hover:bg-red-500/10">{{ __('shop.nav.logout') }}</button>
                            </form>
                        @else
                            <a class="app-mobile-link rounded-2xl px-3 py-2 text-white/80 hover:bg-white/5 hover:text-white" href="{{ route('login') }}">{{ __('shop.nav.login') }}</a>
                            <a class="rounded-2xl bg-yellow-400 px-3 py-2 font-semibold text-slate-950" href="{{ route('register') }}">{{ __('shop.nav.register') }}</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <div class="container mt-4 space-y-3">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <div class="flex items-start gap-3 pe-8">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('shop.a11y.close') }}"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    <div class="flex items-start gap-3 pe-8">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('shop.a11y.close') }}"></button>
                </div>
            @endif
        </div>

        <main class="container my-6 flex-1">
            @yield('content')
        </main>

        <footer class="mt-8 bg-slate-950 py-6 text-slate-400">
            <div class="container text-center text-sm">
                <p>&copy; {{ date('Y') }} {{ __('shop.brand') }}. {{ __('shop.footer.rights') }}</p>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
