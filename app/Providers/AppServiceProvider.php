<?php

namespace App\Providers;

use App\Models\LeaveRequest;
use Illuminate\Support\Facades\Auth;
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
        View::composer('components.sidebar', function ($view) {
            $pendingLeavesCount = 0;
            $user = Auth::user();

            if ($user) {
                if ($user->hasGlobalAccess() || $user->isCompanyAdmin()) {
                    $pendingLeavesCount = LeaveRequest::where('status', LeaveRequest::STATUS_PENDING)->count();
                }
            }

            $view->with('pendingLeavesCount', $pendingLeavesCount);
        });
    }
}
