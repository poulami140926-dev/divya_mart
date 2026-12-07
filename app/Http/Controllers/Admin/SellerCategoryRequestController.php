<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SellerCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SellerCategoryRequestController extends Controller
{
    public function index(): View
    {
        return view('admin.category-requests.index', [
            'requests' => SellerCategoryRequest::with(['seller', 'reviewer', 'category'])
                ->latest()
                ->paginate(15),
        ]);
    }

    public function approve(Request $request, SellerCategoryRequest $categoryRequest): RedirectResponse
    {
        abort_unless($categoryRequest->status === 'pending', 409);

        $categoryExists = Category::query()
            ->whereNull('parent_id')
            ->where('name', $categoryRequest->name)
            ->exists();

        if ($categoryExists) {
            return redirect()
                ->route('admin.category-requests.index')
                ->withErrors([
                    'category' => 'This category has already been added. Reject or resolve the duplicate request.',
                ]);
        }

        DB::transaction(function () use ($request, $categoryRequest): void {
            $category = Category::create([
                'name' => $categoryRequest->name,
                'commission_percentage' => 0,
            ]);

            $categoryRequest->update([
                'status' => 'approved',
                'category_id' => $category->id,
                'reviewed_by' => $request->user('admin')->id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.category-requests.index')
            ->with('status', $categoryRequest->name.' category request approved and added.');
    }

    public function reject(Request $request, SellerCategoryRequest $categoryRequest): RedirectResponse
    {
        abort_unless($categoryRequest->status === 'pending', 409);

        $categoryRequest->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user('admin')->id,
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('admin.category-requests.index')
            ->with('status', $categoryRequest->name.' category request rejected.');
    }
}
