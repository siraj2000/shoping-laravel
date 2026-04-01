<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $favorites = $request->user()
            ->favoriteProducts()
            ->where('status', true)
            ->with('category')
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('favorites.index', [
            'favorites' => $favorites,
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $request->user()->favoriteProducts()->syncWithoutDetaching([$product->id]);

        return back()->with('success', __('shop.flash.favorite_added'));
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $request->user()->favoriteProducts()->detach($product->id);

        return back()->with('success', __('shop.flash.favorite_removed'));
    }
}
