<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Keterangan waktu seperti "2 jam yang lalu" dan nama bulan mengikuti bahasa aplikasi.
        Carbon::setLocale(config('app.locale'));

        Gate::define('staff', fn ($user) => $user->role === 'petugas');
        Gate::define('reporter', fn ($user) => $user->role === 'pelapor');
    }
}
