<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::define('staff', fn ($user) => $user->role === 'petugas');
        Gate::define('reporter', fn ($user) => $user->role === 'pelapor');
    }
}
