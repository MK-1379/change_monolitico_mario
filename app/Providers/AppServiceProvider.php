<?php

namespace App\Providers;

use App\Models\Peticione;
use App\Policies\PeticionePolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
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
        // La web usa Bootstrap, así que la paginación también
        Paginator::useBootstrapFive();

        // Asocia el modelo Peticione con su Policy
        Gate::policy(Peticione::class, PeticionePolicy::class);
    }
}
