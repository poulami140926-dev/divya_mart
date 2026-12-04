<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryBrowserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'category' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->whereNull('parent_id')
                    ->whereNull('deleted_at'),
            ],
        ]);

        $categories = Category::query()
            ->whereNull('parent_id')
            ->with(['children' => fn ($query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get();

        $selectedCategory = $categories->firstWhere('id', (int) ($filters['category'] ?? 0))
            ?? $categories->first();

        return view('categories.index', [
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }
}
