<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Project;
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
        View::composer('components.header', function ($view) {
            $headerCategories = Category::where('status', 'approved')
                ->withCount(['projects' => function ($q) {
                    $q->where('status', 'approved');
                }])
                ->orderBy('name', 'asc')
                ->take(8)
                ->get();

            $totalApprovedProjects = Project::where('status', 'approved')->count();

            $view->with([
                'headerCategories'      => $headerCategories,
                'totalApprovedProjects' => $totalApprovedProjects,
            ]);
        });
    }
}
