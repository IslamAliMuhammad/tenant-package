<?php

use Illuminate\Support\Facades\Route;
use Covac\Tenant\Livewire\TenantIndex;
use Covac\Tenant\Livewire\TenantCreate;

Route::middleware(['web', 'auth'])
    ->prefix('admin/tenants')
    ->name('tenants.')
    ->group(function () {
        Route::get('/', TenantIndex::class)->name('index');
        Route::get('/create', TenantCreate::class)->name('create');
    });
