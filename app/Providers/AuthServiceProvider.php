<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::defaultView('pagination::default');

        Gate::define('edit-user', function (User $me, User $user){
            return $me->is_admin || $me->is($user);
        });
    }
}
