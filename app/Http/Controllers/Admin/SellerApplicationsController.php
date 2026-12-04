<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Seller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SellerApplicationsController extends Controller
{
    public function show(Seller $seller): View
    {
        return view('admin.seller-application-show', [
            'application' => $seller,
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'in:pending,under_review,approved,rejected'],
        ]);

        $applications = Seller::query()
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('application_number', 'like', "%{$search}%")
                        ->orWhere('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('shop_name', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $statusCounts = Seller::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $commissionRates = Category::withTrashed()
            ->whereNull('parent_id')
            ->whereIn('name', $applications->getCollection()->pluck('primary_category')->unique())
            ->get()
            ->mapWithKeys(fn (Category $category): array => [
                $category->name => $category->effectiveCommissionPercentage(),
            ]);

        return view('admin.seller-applications', [
            'applications' => $applications,
            'search' => $filters['search'] ?? '',
            'status' => $filters['status'] ?? '',
            'totalCount' => $statusCounts->sum(),
            'pendingCount' => $statusCounts->get('pending', 0),
            'approvedCount' => $statusCounts->get('approved', 0),
            'commissionRates' => $commissionRates,
        ]);
    }

    public function approve(Request $request, Seller $seller): RedirectResponse
    {
        abort_unless(in_array($seller->status, ['pending', 'under_review'], true), 409);

        $categoryExists = Category::withTrashed()
            ->whereNull('parent_id')
            ->where('name', $seller->primary_category)
            ->exists();

        if (!$categoryExists) {
            return redirect()
                ->route('admin.seller-applications')
                ->withErrors([
                    'category' => 'The selected category no longer exists. Update the seller category before approving.',
                ]);
        }

        $data = $request->validate([
            'commission_percentage' => ['required', 'numeric', 'between:0,100'],
        ]);

        DB::transaction(function () use ($seller, $data): void {
            $seller->update([
                'status' => 'approved',
                'commission_percentage' => $data['commission_percentage'],
            ]);
        });

        return redirect()
            ->route('admin.seller-applications')
            ->with('status', $seller->shop_name.' approved with a '.$data['commission_percentage'].'% commission.');
    }

    public function reject(Seller $seller): RedirectResponse
    {
        abort_unless(in_array($seller->status, ['pending', 'under_review'], true), 409);

        $seller->update(['status' => 'rejected']);

        return redirect()
            ->route('admin.seller-applications')
            ->with('status', $seller->shop_name.' application rejected.');
    }
}
