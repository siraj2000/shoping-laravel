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
<body class="min-h-screen bg-shop-bg text-shop-dark">
    <div class="flex min-h-screen flex-col" x-data="{ mobileOpen: false, categoryOpen: false, userOpen: false }">
        <div class="shop-announcement">
            {{ __('shop.announcement') }} · Curated essentials for a cleaner everyday look
        </div>

        <nav class="shop-header sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
            <div class="container py-4">
                <div class="shop-header-row flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center justify-between gap-4 lg:min-w-fit">
                        <a class="inline-flex items-center gap-3 text-lg font-bold text-slate-900" href="{{ route('home') }}">
                            <span class="shop-logo-mark">◆</span>
                            <span>{{ __('shop.brand') }}</span>
                        </a>
                        <button
                            type="button"
                            class="shop-header-icon inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white text-lg text-slate-700 shadow-sm lg:hidden"
                            @click="mobileOpen = ! mobileOpen"
                            :aria-expanded="mobileOpen"
                            aria-label="{{ __('shop.a11y.toggle_nav') }}"
                        >
                            <i class="bi" :class="mobileOpen ? 'bi-x-lg' : 'bi-list'"></i>
                        </button>
                    </div>

                    <div class="search-bar-shop order-3 lg:order-2 lg:flex-1">
                        <form class="relative" method="get" action="{{ route('products.index') }}">
                            <i class="bi bi-search search-icon"></i>
                            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('shop.nav.search_placeholder') }}" aria-label="{{ __('shop.nav.search_aria') }}">
                        </form>
                    </div>

                    <div class="hidden items-center gap-3 lg:order-3 lg:flex">
                        <button type="button" class="theme-toggle" onclick="window.toggleAppTheme()" aria-label="Toggle dark mode">
                            <i class="bi bi-moon-stars-fill theme-icon-dark"></i>
                            <i class="bi bi-sun-fill theme-icon-light"></i>
                        </button>
                        <div class="shop-header-chip inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-sm shadow-sm">
                            <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-shop' : 'text-slate-500 hover:text-slate-900' }}">{{ __('shop.locale.en') }}</a>
                            <span class="text-slate-300">|</span>
                            <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'font-bold text-shop' : 'text-slate-500 hover:text-slate-900' }}">{{ __('shop.locale.ar') }}</a>
                        </div>

                        @auth
                            <a class="shop-header-link inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-medium {{ request()->routeIs('profile.*') ? 'is-active bg-shop-primary/10 text-shop' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}" href="{{ route('profile.show') }}">
                                <i class="bi bi-person-circle"></i>
                                <span>My Profile</span>
                            </a>
                            <a class="shop-header-icon relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm hover:text-shop-primary-dark" href="{{ route('favorites.index') }}" title="{{ __('shop.nav.favorites') }}">
                                <i class="bi bi-heart text-lg"></i>
                                @if ($favoriteCount > 0)
                                    <span class="cart-badge absolute -top-1 -end-1 bg-red-500">{{ $favoriteCount > 99 ? '99+' : $favoriteCount }}</span>
                                @endif
                            </a>
                            <a class="shop-header-icon relative inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm hover:text-shop-primary-dark" href="{{ route('cart.index') }}" title="{{ __('shop.nav.cart') }}">
                                <i class="bi bi-cart3 text-lg"></i>
                                @if ($cartCount > 0)
                                    <span class="cart-badge absolute -top-1 -end-1 bg-shop-primary">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                                @endif
                            </a>
                            <div class="relative" @click.outside="userOpen = false">
                                <button type="button" class="shop-header-user inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm transition hover:-translate-y-px hover:border-slate-300 {{ request()->routeIs('profile.show') ? 'bg-shop-primary/10 text-shop' : '' }}" @click="userOpen = ! userOpen">
                                    <img
                                        src="{{ Auth::user()->avatarUrl() }}"
                                        alt="{{ Auth::user()->name }}"
                                        class="h-9 w-9 rounded-full border border-slate-200 object-cover"
                                        referrerpolicy="no-referrer-when-downgrade"
                                    >
                                    <span class="hidden font-medium text-slate-700 xl:inline">{{ Auth::user()->name }}</span>
                                    <i class="bi bi-chevron-down text-xs text-slate-400 transition" :class="userOpen ? 'rotate-180' : ''"></i>
                                </button>
                                <div x-cloak x-show="userOpen" x-transition class="shop-header-dropdown absolute end-0 mt-2 w-60 rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl">
                                    <a class="dropdown-item {{ request()->routeIs('profile.show') ? 'bg-shop-primary/10 text-shop' : '' }}" href="{{ route('profile.show') }}">
                                        <img
                                            src="{{ Auth::user()->avatarUrl() }}"
                                            alt="{{ Auth::user()->name }}"
                                            class="h-6 w-6 rounded-full object-cover"
                                            referrerpolicy="no-referrer-when-downgrade"
                                        >
                                        <span>My profile</span>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    @if (Auth::user()->isAdmin())
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>{{ __('shop.nav.dashboard') }}</a>
                                        <a class="dropdown-item" href="{{ route('admin.attributes') }}"><i class="bi bi-sliders"></i>{{ __('shop.admin.attributes_tab') }}</a>
                                        @if (Auth::user()->isSuperAdmin())
                                            <a class="dropdown-item" href="{{ route('super-admin.dashboard') }}"><i class="bi bi-shield-lock"></i>{{ __('shop.admin.super_admin_nav') }}</a>
                                        @endif
                                        <div class="dropdown-divider"></div>
                                    @endif
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-red-600"><i class="bi bi-box-arrow-right"></i>{{ __('shop.nav.logout') }}</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a class="shop-header-icon inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm hover:text-shop-primary-dark" href="{{ route('login') }}" title="{{ __('shop.nav.favorites') }}">
                                <i class="bi bi-heart text-lg"></i>
                            </a>
                            <a class="shop-header-icon inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm hover:text-shop-primary-dark" href="{{ route('login') }}" title="{{ __('shop.nav.login_cart_hint') }}">
                                <i class="bi bi-cart3 text-lg"></i>
                            </a>
                            <a class="shop-header-link inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>{{ __('shop.nav.login') }}</span>
                            </a>
                            <a class="btn btn-shop" href="{{ route('register') }}">{{ __('shop.nav.register') }}</a>
                        @endauth
                    </div>
                </div>

                <div class="shop-header-divider hidden items-center gap-2 border-t border-slate-200/80 pt-4 lg:flex">
                    <a class="shop-header-link {{ request()->routeIs('home') ? 'is-active bg-shop-primary/10 text-shop' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} rounded-full px-4 py-2 text-sm font-medium" href="{{ route('home') }}">{{ __('shop.nav.home') }}</a>
                    <a class="shop-header-link {{ request()->routeIs('products.*') ? 'is-active bg-shop-primary/10 text-shop' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} rounded-full px-4 py-2 text-sm font-medium" href="{{ route('products.index') }}">{{ __('shop.nav.shop') }}</a>
                    <a class="shop-header-link {{ request()->routeIs('products.recent') ? 'is-active bg-shop-primary/10 text-shop' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} rounded-full px-4 py-2 text-sm font-medium" href="{{ route('products.recent') }}">{{ __('shop.nav.recently_added') }}</a>
                    <div class="relative" @click.outside="categoryOpen = false">
                        <button type="button" class="shop-header-link inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900" @click="categoryOpen = ! categoryOpen">
                            <span>{{ __('shop.nav.categories') }}</span>
                            <i class="bi bi-chevron-down text-xs transition" :class="categoryOpen ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-cloak x-show="categoryOpen" x-transition class="shop-header-dropdown absolute start-0 z-30 mt-2 w-72 rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl">
                            <div class="max-h-72 overflow-y-auto">
                                @forelse ($navCategories as $cat)
                                    <a class="dropdown-item" href="{{ route('categories.show', $cat->slug) }}">{{ $cat->localName() }}</a>
                                @empty
                                    <span class="dropdown-item text-slate-400">{{ __('shop.nav.no_categories') }}</span>
                                @endforelse
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item font-semibold text-shop" href="{{ route('products.index') }}">{{ __('shop.nav.view_all_products') }}</a>
                        </div>
                    </div>
                </div>

                <div x-cloak x-show="mobileOpen" x-transition class="shop-mobile-panel mt-4 space-y-4 border-t border-slate-200 pt-4 lg:hidden">
                    <button type="button" class="theme-toggle" onclick="window.toggleAppTheme()" aria-label="Toggle dark mode">
                        <i class="bi bi-moon-stars-fill theme-icon-dark"></i>
                        <i class="bi bi-sun-fill theme-icon-light"></i>
                    </button>
                    <div class="shop-mobile-chip inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                        <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'font-bold text-shop' : 'text-slate-500' }}">{{ __('shop.locale.en') }}</a>
                        <span class="text-slate-300">|</span>
                        <a href="{{ route('locale.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'font-bold text-shop' : 'text-slate-500' }}">{{ __('shop.locale.ar') }}</a>
                    </div>

                    <div class="flex flex-col gap-2 text-sm">
                        <a class="shop-mobile-link {{ request()->routeIs('home') ? 'is-active bg-shop-primary/10 text-shop' : 'text-slate-600' }} rounded-2xl px-3 py-2" href="{{ route('home') }}">{{ __('shop.nav.home') }}</a>
                        <a class="shop-mobile-link {{ request()->routeIs('products.*') ? 'is-active bg-shop-primary/10 text-shop' : 'text-slate-600' }} rounded-2xl px-3 py-2" href="{{ route('products.index') }}">{{ __('shop.nav.shop') }}</a>
                        <a class="shop-mobile-link {{ request()->routeIs('products.recent') ? 'is-active bg-shop-primary/10 text-shop' : 'text-slate-600' }} rounded-2xl px-3 py-2" href="{{ route('products.recent') }}">{{ __('shop.nav.recently_added') }}</a>
                        <div class="shop-mobile-card rounded-2xl border border-slate-200 bg-slate-50 p-3">
                            <div class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">{{ __('shop.nav.categories') }}</div>
                            <div class="flex flex-col gap-1">
                                @forelse ($navCategories as $cat)
                                    <a class="shop-mobile-link rounded-xl px-3 py-2 text-slate-600 hover:bg-white" href="{{ route('categories.show', $cat->slug) }}">{{ $cat->localName() }}</a>
                                @empty
                                    <span class="rounded-xl px-3 py-2 text-slate-400">{{ __('shop.nav.no_categories') }}</span>
                                @endforelse
                            </div>
                        </div>

                        @auth
                            <a class="shop-mobile-link {{ request()->routeIs('profile.*') ? 'is-active bg-shop-primary/10 text-shop' : 'text-slate-600' }} rounded-2xl px-3 py-2" href="{{ route('profile.show') }}">My Profile</a>
                            <a class="shop-mobile-link rounded-2xl px-3 py-2 text-slate-600" href="{{ route('favorites.index') }}">{{ __('shop.nav.favorites') }}</a>
                            <a class="shop-mobile-link rounded-2xl px-3 py-2 text-slate-600" href="{{ route('cart.index') }}">{{ __('shop.nav.cart') }}</a>
                            @if (Auth::user()->isAdmin())
                                <a class="shop-mobile-link rounded-2xl px-3 py-2 text-shop" href="{{ route('admin.dashboard') }}">{{ __('shop.nav.dashboard') }}</a>
                                <a class="shop-mobile-link rounded-2xl px-3 py-2 text-shop" href="{{ route('admin.attributes') }}">{{ __('shop.admin.attributes_tab') }}</a>
                                @if (Auth::user()->isSuperAdmin())
                                    <a class="shop-mobile-link rounded-2xl px-3 py-2 text-shop" href="{{ route('super-admin.dashboard') }}">{{ __('shop.admin.super_admin_nav') }}</a>
                                @endif
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-2xl px-3 py-2 text-left text-red-600 hover:bg-red-50">{{ __('shop.nav.logout') }}</button>
                            </form>
                        @else
                            <a class="shop-mobile-link rounded-2xl px-3 py-2 text-slate-600" href="{{ route('login') }}">{{ __('shop.nav.login') }}</a>
                            <a class="btn btn-shop w-full" href="{{ route('register') }}">{{ __('shop.nav.register') }}</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <div class="container mt-5 space-y-3">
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

        <main class="flex-1">
            @hasSection('fullwidth')
                @yield('fullwidth')
            @else
                <div class="container pb-14 pt-8">
                    @yield('content')
                </div>
            @endif
        </main>

        @include('partials.shop-footer')
    </div>

    @stack('scripts')
</body>
</html>
