<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HomeBanner;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('index', [
            'categories' => Category::query()
                ->whereNull('parent_id')
                ->orderBy('name')
                ->get(),
            'publishedProducts' => Product::published()
                ->with('category')
                ->latest('published_at')
                ->limit(4)
                ->get(),
            'pujaProducts' => Product::published()
                ->whereHas('category', fn ($query) => $query->where('name', 'like', '%Puja%')
                    ->orWhereHas('parent', fn ($parentQuery) => $parentQuery->where('name', 'like', '%Puja%')))
                ->with('category')
                ->latest('published_at')
                ->limit(4)
                ->get(),
            'homeBanners' => HomeBanner::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'tilePromotions' => Promotion::query()
                ->where('is_active', true)
                ->where('placement', 'tile')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
            'calloutPromotions' => Promotion::query()
                ->where('is_active', true)
                ->where('placement', 'callout')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }
}
