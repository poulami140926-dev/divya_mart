<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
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

        return view('admin.seller-applications', [
            'applications' => $applications,
            'search' => $filters['search'] ?? '',
            'status' => $filters['status'] ?? '',
            'totalCount' => $statusCounts->sum(),
            'pendingCount' => $statusCounts->get('pending', 0),
            'approvedCount' => $statusCounts->get('approved', 0),
        ]);
    }
}
