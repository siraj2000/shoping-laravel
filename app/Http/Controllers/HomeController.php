<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::query()
            ->where('status', true)
            ->where('featured', true)
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::query()
            ->where('status', true)
            ->orderBy(app()->getLocale() === 'ar' ? 'name_ar' : 'name')
            ->get();

        $latestProducts = Product::query()
            ->where('status', true)
            ->with('category')
            ->latest()
            ->take(4)
            ->get();

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'latestProducts' => $latestProducts,
        ]);
    }
}
