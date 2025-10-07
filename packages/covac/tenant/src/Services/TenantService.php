<?php

namespace Covac\Tenant\Services;

use Covac\Tenant\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class TenantService
{
    public function createTenant(array $data)
    {
        $database = 'tenant_' . Str::slug($data['name']) . '_' . time();

        // Create tenant record
        $tenant = Tenant::create([
            'name' => $data['name'],
            'domain' => $data['domain'],
            'database' => $database,
            'status' => 'active',
        ]);

        // Create database
        DB::statement("CREATE DATABASE `{$database}`");

        // Configure and migrate
        $tenant->configure();

        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations',
            '--force' => true,
        ]);

        return $tenant;
    }

    public function deleteTenant(Tenant $tenant)
    {
        $database = $tenant->database;

        // Drop database
        DB::statement("DROP DATABASE IF EXISTS `{$database}`");

        // Delete tenant record
        $tenant->delete();
    }
}
