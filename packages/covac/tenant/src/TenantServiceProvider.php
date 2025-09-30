<?php

namespace Covac\Tenant;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;
use Covac\Tenant\Middleware\TenantMiddleware;
use Livewire\Livewire;

class TenantServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(\Covac\Tenant\Services\TenantService::class);
    }

    public function boot(Router $router)
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'tenant');
        
        // Load routes AFTER auth is ready
        $this->app->booted(function () {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        });
        
        $router->aliasMiddleware('tenant', TenantMiddleware::class);
        
        // Register Livewire components
        Livewire::component('tenant-index', \Covac\Tenant\Livewire\TenantIndex::class);
        Livewire::component('tenant-create', \Covac\Tenant\Livewire\TenantCreate::class);
        
        $this->publishes([
            __DIR__.'/../config/tenant.php' => config_path('tenant.php'),
        ], 'tenant-config');
    }
}
