<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use App\Models\User;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('login', function ($request) {
        return Limit::perMinute(5)->by($request->ip());
        });
        Password::defaults(function () {
            return Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });
            Gate::define('access-dashboard', function (User $user) {
        return $user->email_verified_at !== null;
    });

        Gate::define('acceder-panel-admin', function ($user) {
            return $user->role === 'admin';
        });

        Gate::define('editar-publicacion', function ($user, $post) {
            return $user->id === $post->user_id;
        });

        Gate::define('eliminar-usuario', function ($user) {
            return $user->role === 'admin' && $user->is_active;
        });
    }
}
