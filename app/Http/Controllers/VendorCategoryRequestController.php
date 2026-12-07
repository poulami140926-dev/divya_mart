<?php

namespace App\Http\Controllers;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VendorCategoryRequestController extends Controller
{
    public function index(Request $request): View
    {
        $seller = $request->user('seller')->seller;

        return view('vendor.category-requests.index', [
            'requests' => $seller->categoryRequests()->latest()->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('categories', 'name')->where(
                    fn (Builder $query): Builder => $query
                        ->whereNull('parent_id')
                        ->whereNull('deleted_at')
                ),
                Rule::unique('seller_category_requests', 'name')->where(
                    fn (Builder $query): Builder => $query->where('status', 'pending')
                ),
            ],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $request->user('seller')->seller->categoryRequests()->create($data);

        return redirect()
            ->route('vendor.category-requests.index')
            ->with('status', 'Your category request has been sent to the admin for review.');
    }
}
