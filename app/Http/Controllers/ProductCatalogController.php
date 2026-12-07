<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::published()
            ->when($request->routeIs('products.ev'), fn (Builder $query) => $query->whereHas(
                'category',
                fn (Builder $categoryQuery) => $categoryQuery->where('name', 'like', '%EV%')
                    ->orWhereHas('parent', fn (Builder $parentQuery) => $parentQuery->where('name', 'like', '%EV%'))
            ))
            ->when($request->routeIs('products.puja'), fn (Builder $query) => $query->whereHas(
                'category',
                fn (Builder $categoryQuery) => $categoryQuery->where('name', 'like', '%Puja%')
                    ->orWhereHas('parent', fn (Builder $parentQuery) => $parentQuery->where('name', 'like', '%Puja%'))
            ))
            ->with(['category', 'variants'])
            ->latest('published_at')
            ->paginate(16)
            ->withQueryString();

        return view('products', [
            'products' => $products,
            'categories' => Category::query()->whereNull('parent_id')->orderBy('name')->limit(5)->get(),
        ]);
    }

    public function show(?string $slug = null): View|RedirectResponse
    {
        if ($slug === null) {
            return redirect()->route('products');
        }

        $product = Product::published()
            ->with(['category', 'seller', 'variants'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('products.show', ['product' => $product]);
    }
}
