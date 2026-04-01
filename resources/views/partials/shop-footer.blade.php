<footer class="shop-footer mt-10 border-t border-white/10 py-12">
    <div class="container">
        <div class="grid gap-10 border-b border-white/10 pb-10 md:grid-cols-2 lg:grid-cols-4">
            <div>
                <div class="mb-4 flex items-center gap-3">
                    <span class="shop-logo-mark">◆</span>
                    <span class="text-lg font-bold text-white">{{ $storeSettings['store_name'] ?? __('shop.brand') }}</span>
                </div>
                <p class="mb-4 text-sm leading-6 text-slate-400">{{ $storeSettings['footer_tagline'] ?? __('shop.footer.tagline') }}</p>
                <div class="flex items-center gap-3 text-slate-400">
                    <a href="{{ $storeSettings['facebook_url'] ?: route('pages.show', 'contact') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 hover:border-white/20 hover:text-white" aria-label="{{ __('shop.footer_social.facebook') }}"><i class="bi bi-facebook"></i></a>
                    <a href="{{ $storeSettings['instagram_url'] ?: route('pages.show', 'contact') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 hover:border-white/20 hover:text-white" aria-label="{{ __('shop.footer_social.instagram') }}"><i class="bi bi-instagram"></i></a>
                    <a href="{{ $storeSettings['twitter_url'] ?: route('pages.show', 'contact') }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 hover:border-white/20 hover:text-white" aria-label="{{ __('shop.footer_social.twitter') }}"><i class="bi bi-twitter-x"></i></a>
                </div>
                @if (!empty($storeSettings['store_email']) || !empty($storeSettings['store_phone']) || !empty($storeSettings['store_address']))
                    <div class="mt-4 space-y-1 text-sm text-slate-400">
                        @if (!empty($storeSettings['store_email']))
                            <div>{{ $storeSettings['store_email'] }}</div>
                        @endif
                        @if (!empty($storeSettings['store_phone']))
                            <div>{{ $storeSettings['store_phone'] }}</div>
                        @endif
                        @if (!empty($storeSettings['store_address']))
                            <div>{{ $storeSettings['store_address'] }}</div>
                        @endif
                    </div>
                @endif
            </div>

            <div>
                <h6 class="mb-4 text-xs font-bold uppercase tracking-[0.25em] text-white">{{ __('shop.footer.shop') }}</h6>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="{{ route('products.index') }}" class="hover:text-white">{{ __('shop.footer.all_products') }}</a></li>
                    <li><a href="{{ route('products.index', ['sort' => 'newest']) }}" class="hover:text-white">{{ __('shop.footer.new_arrivals') }}</a></li>
                    <li><a href="{{ route('home') }}#featured" class="hover:text-white">{{ __('shop.footer.featured') }}</a></li>
                </ul>
            </div>

            <div>
                <h6 class="mb-4 text-xs font-bold uppercase tracking-[0.25em] text-white">{{ __('shop.footer.support') }}</h6>
                <ul class="space-y-3 text-sm text-slate-400">
                    <li><a href="{{ route('pages.show', 'contact') }}" class="hover:text-white">{{ __('shop.footer.contact') }}</a></li>
                    <li><a href="{{ route('pages.show', 'faq') }}" class="hover:text-white">{{ __('shop.footer.faq') }}</a></li>
                    <li><a href="{{ route('pages.show', 'shipping') }}" class="hover:text-white">{{ __('shop.footer.shipping') }}</a></li>
                </ul>
            </div>

            <div>
                <h6 class="mb-4 text-xs font-bold uppercase tracking-[0.25em] text-white">{{ __('shop.footer.stay_updated') }}</h6>
                <p class="mb-4 text-sm text-slate-400">{{ __('shop.footer.newsletter_hint') }}</p>
                <form class="flex flex-col gap-3 sm:flex-row" method="POST" action="{{ route('newsletter.subscribe') }}">
                    @csrf
                    <input type="hidden" name="source" value="footer">
                    <input type="email" name="email" value="{{ old('source') === 'footer' ? old('email') : '' }}" class="w-full rounded-full border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-white/20 focus:outline-none" placeholder="{{ __('shop.footer.email_placeholder') }}" required>
                    <button type="submit" class="btn btn-shop whitespace-nowrap">{{ __('shop.footer.subscribe') }}</button>
                </form>
                @if (session('newsletter_source') === 'footer' && session('newsletter_success'))
                    <p class="mt-3 text-sm text-emerald-300">{{ session('newsletter_success') }}</p>
                @endif
                @if (old('source') === 'footer')
                    @error('email')
                        <p class="mt-3 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                @endif
            </div>
        </div>

        <div class="flex flex-col gap-3 pt-6 text-sm text-slate-500 md:flex-row md:items-center md:justify-between">
            <span>&copy; {{ date('Y') }} {{ $storeSettings['store_name'] ?? __('shop.brand') }}. {{ __('shop.footer.rights') }}</span>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('pages.show', 'privacy') }}" class="hover:text-white">{{ __('shop.footer.privacy') }}</a>
                <a href="{{ route('pages.show', 'terms') }}" class="hover:text-white">{{ __('shop.footer.terms') }}</a>
                <a href="{{ route('pages.show', 'cookies') }}" class="hover:text-white">{{ __('shop.footer.cookies') }}</a>
            </div>
        </div>
    </div>
</footer>
