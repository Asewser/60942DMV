<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        Paginator::defaultView('pagination::bootstrap-5');

        Gate::define('edit-user', function (User $me, User $user){
            return $me->is_admin || $me->is($user);
        });

        Gate::define('destroy-user', function (User $me, User $user){
            return $me->is_admin || $me->is($user);
        });
    }
}
