<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Profile;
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
        View::composer('*', function ($view) {
            if (Auth::check()) {
                $profile = Profile::firstOrCreate(
                    ['user_id' => Auth::id()],
                    ['bio' => null, 'avatar' => null]
                );
                $view->with('profile', $profile);
            }
        });
    }
}
