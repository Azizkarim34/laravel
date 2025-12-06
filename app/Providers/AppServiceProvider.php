<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App as ApplicationFacade;

use Illuminate\Support\Facades\Route as RouteFacade;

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
        // Daftarkan alias middleware 'role' jika router tersedia
        try {
            $router = $this->app->make('router');
            $router->aliasMiddleware('role', \App\Http\Middleware\RoleMiddleware::class);
        } catch (\Exception $e) {
            // tidak apa-apa jika router belum siap
        }
    }
}
