<?php

namespace App\Providers;

use App\Models\Attribute;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StoreSetting;
use App\Models\User;
use App\Policies\AttributePolicy;
use App\Policies\CategoryPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Policies\ProductVariantPolicy;
use App\Policies\StoreSettingPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(StoreSetting::class, StoreSettingPolicy::class);
        Gate::policy(Attribute::class, AttributePolicy::class);
        Gate::policy(ProductVariant::class, ProductVariantPolicy::class);

        View::composer('layouts.shop', function ($view) {
            $cartCount = 0;
            $favoriteCount = 0;
            $favoriteIds = [];
            if (Auth::check()) {
                $cartCount = (int) Cart::query()
                    ->where('user_id', Auth::id())
                    ->sum('quantity');
                $favoriteIds = Auth::user()
                    ->favoriteProducts()
                    ->pluck('products.id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
                $favoriteCount = count($favoriteIds);
            }
            $navCategories = Category::query()
                ->where('status', true)
                ->orderBy(app()->getLocale() === 'ar' ? 'name_ar' : 'name')
                ->take(12)
                ->get();
            $storeSettings = [
                'store_name' => StoreSetting::getValue('store_name', __('shop.brand')),
                'store_email' => StoreSetting::getValue('store_email'),
                'store_phone' => StoreSetting::getValue('store_phone'),
                'store_address' => StoreSetting::getValue('store_address'),
                'footer_tagline' => StoreSetting::getValue('footer_tagline', __('shop.footer.tagline')),
                'facebook_url' => StoreSetting::getValue('facebook_url'),
                'instagram_url' => StoreSetting::getValue('instagram_url'),
                'twitter_url' => StoreSetting::getValue('twitter_url'),
            ];
            $view->with([
                'cartCount' => $cartCount,
                'favoriteCount' => $favoriteCount,
                'favoriteIds' => $favoriteIds,
                'navCategories' => $navCategories,
                'storeSettings' => $storeSettings,
            ]);
        });
    }
}
