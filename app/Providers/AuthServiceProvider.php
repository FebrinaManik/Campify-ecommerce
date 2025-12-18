<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

// ⬇️ import model & policy yang kita pakai
use App\Models\Product;
use App\Policies\ProductPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Product::class => ProductPolicy::class, // 🔐 hubungkan Product dengan ProductPolicy
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Register policies
        $this->registerPolicies();

        // (opsional) contoh Gate tambahan:
        Gate::define('is-admin', fn($user) => $user->role === 'admin');
        Gate::define('is-seller', fn($user) => $user->role === 'seller');
    }
}
