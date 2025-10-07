<?php

namespace Covac\Tenant\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TenantPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Create permissions
        $permissions = [
            'view-tenants',
            'create-tenants',
            'edit-tenants',
            'delete-tenants',
            'suspend-tenants',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create Super Admin role
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo($permissions);

        // Create Tenant Manager role
        $tenantManager = Role::firstOrCreate(['name' => 'tenant-manager', 'guard_name' => 'web']);
        $tenantManager->givePermissionTo(['view-tenants', 'create-tenants', 'edit-tenants']);

    }
}
