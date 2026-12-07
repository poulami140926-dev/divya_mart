<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class VendorDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('vendor.dashboard', [
            'products' => $request->user('seller')->seller
                ->products()
                ->with('category')
                ->latest()
                ->get(),
        ]);
    }
}
