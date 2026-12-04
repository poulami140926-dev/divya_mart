<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Seller;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.header', function ($view): void {
            $view->with(
                'navCategories',
                Category::query()
                    ->whereNull('parent_id')
                    ->with(['children' => fn ($query) => $query->orderBy('name')])
                    ->orderBy('name')
                    ->limit(5)
                    ->get()
            );
        });

        View::composer('admin.partials.sidebar', function ($view): void {
            $view->with(
                'pendingSellerApplicationsCount',
                Seller::query()->where('status', 'pending')->count()
            );
        });
    }
}
