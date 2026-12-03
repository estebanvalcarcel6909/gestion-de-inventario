<?php

namespace App\Providers;

use App\Models\Producto;
use App\Models\User;
use App\Policies\ProductoPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Producto::class, ProductoPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        // Todos los roles registran entradas.
        Gate::define('registrar-entrada', fn (User $user) => true);

        // Las salidas las registran jefe y administrador.
        Gate::define('registrar-salida', fn (User $user) => $user->isJefe() || $user->isAdmin());
    }
}
