<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductSubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductReviewController extends Controller
{
    public function __construct(private readonly ProductSubmissionService $productSubmissionService) {}

    public function create(): View
    {
        $categories = Category::query()->orderBy('parent_id')->orderBy('name')->get();

        return view('admin.products.create', [
            'product' => new Product,
            'seller' => null,
            'categories' => $categories,
            'commissionRate' => $categories->first()?->effectiveCommissionPercentage() ?? 0,
            'action' => route('admin.products.store'),
            'isAdminReview' => false,
            'isAdminCreate' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $categories = Category::query()->get();
        $data = $request->validate(
            $this->productSubmissionService->rules($request, null, $categories->modelKeys())
        );
        $category = $categories->firstWhere('id', (int) $data['category_id']);
        abort_if(! $category, 422, 'The selected category is unavailable.');

        $product = $this->productSubmissionService->save(
            $request,
            new Product,
            null,
            $category,
            $data,
            true,
            $request->user('admin')->id
        );

        return redirect()
            ->route('admin.products.index')
            ->with('status', $product->name.' has been added and published.');
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected'])],
        ]);
        $status = $filters['status'] ?? '';

        return view('admin.products.index', [
            'products' => Product::with(['seller', 'category'])
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function edit(Product $product): View
    {
        $product->load(['seller', 'category', 'variants']);
        $categories = Category::query()->orderBy('parent_id')->orderBy('name')->get();

        return view('admin.products.edit', [
            'product' => $product,
            'seller' => $product->seller,
            'categories' => $categories,
            'action' => route('admin.products.update', $product),
            'isAdminReview' => true,
            'isAdminCreate' => false,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'decision' => ['required', Rule::in(['save', 'publish'])],
        ]);

        $categories = Category::query()->get();
        $data = $request->validate(
            $this->productSubmissionService->rules($request, $product, $categories->modelKeys())
        );
        $category = $categories->firstWhere('id', (int) $data['category_id']);
        abort_if(! $category, 422, 'The selected category is unavailable.');

        $publish = $request->input('decision') === 'publish';
        $this->productSubmissionService->save(
            $request,
            $product,
            $product->seller,
            $category,
            $data,
            $publish,
            $request->user('admin')->id
        );

        return redirect()
            ->route('admin.products.index')
            ->with('status', $publish
                ? $product->name.' has been approved and published.'
                : $product->name.' changes have been saved.');
    }

    public function reject(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->status === 'pending', 409);

        $product->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user('admin')->id,
            'reviewed_at' => now(),
            'published_at' => null,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('status', $product->name.' submission rejected.');
    }
}
