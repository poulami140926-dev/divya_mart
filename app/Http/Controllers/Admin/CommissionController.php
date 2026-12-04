<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommissionController extends Controller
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
            ->with([
                'children' => fn ($query) => $query->orderBy('name'),
                'children.parent',
            ])
            ->orderBy('name')
            ->get();

        $selectedCategory = $categories->firstWhere('id', (int) ($filters['category'] ?? 0))
            ?? $categories->first();

        return view('admin.commissions.index', [
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        abort_unless($category->parent_id === null, 404);

        $data = $request->validate([
            'commission_percentage' => ['required', 'numeric', 'between:0,100'],
            'subcategories' => ['sometimes', 'array'],
            'subcategories.*' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        DB::transaction(function () use ($category, $data): void {
            $category->update([
                'commission_percentage' => $data['commission_percentage'],
            ]);

            $overrides = $data['subcategories'] ?? [];
            foreach ($category->children()->get() as $subcategory) {
                if (!array_key_exists($subcategory->getKey(), $overrides)) {
                    continue;
                }

                $subcategory->update([
                    'commission_percentage' => $overrides[$subcategory->getKey()],
                ]);
            }
        });

        return redirect()
            ->route('admin.commissions.index', ['category' => $category->getKey()])
            ->with('status', 'Commission rates saved.');
    }
}
