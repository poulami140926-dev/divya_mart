<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Services\ProductSubmissionService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorProductController extends Controller
{
    public function __construct(private readonly ProductSubmissionService $productSubmissionService) {}

    public function index(Request $request): View
    {
        return view('vendor.products.index', [
            'products' => $request->user('seller')->seller
                ->products()
                ->with('category')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create(Request $request): View
    {
        $seller = $request->user('seller')->seller;
        $categories = $this->sellerCategories($seller);

        return view('vendor.products.create', [
            'product' => new Product,
            'categories' => $categories,
            'seller' => $seller,
            'commissionRate' => $seller->commission_percentage
                ?? $categories->first()?->effectiveCommissionPercentage()
                ?? 0,
            'action' => route('vendor.products.store'),
            'isAdminReview' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $seller = $request->user('seller')->seller;
        $categories = $this->sellerCategories($seller);
        if ($categories->isEmpty()) {
            return redirect()
                ->route('vendor.products.create')
                ->with('error', 'Your assigned category is unavailable. Please contact seller support.');
        }

        $data = $request->validate(
            $this->productSubmissionService->rules($request, null, $categories->modelKeys())
        );
        $category = $categories->firstWhere('id', (int) $data['category_id']);
        abort_if(! $category, 422, 'The selected category is unavailable.');

        $this->productSubmissionService->save(
            $request,
            new Product,
            $seller,
            $category,
            $data
        );

        return redirect()
            ->route('vendor.products.index')
            ->with('status', 'Product submitted for admin review. It will appear in the store after approval.');
    }

    /**
     * @return Collection<int, Category>
     */
    private function sellerCategories(Seller $seller): Collection
    {
        $category = Category::query()
            ->whereNull('parent_id')
            ->where('name', $seller->primary_category)
            ->first();

        if (! $category) {
            return new Collection;
        }

        return Category::query()
            ->whereKey($category->id)
            ->orWhere('parent_id', $category->id)
            ->orderBy('parent_id')
            ->orderBy('name')
            ->get();
    }
}
