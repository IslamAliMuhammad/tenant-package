<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Covac\Tenant\Database\Seeders\TenantPermissionsSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        // Get the Super Admin role
        $superAdmin = Role::where('name', 'super-admin')->first();

        // Create the user
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'), // Replace with a secure password
            ]

        );

        // Assign the role
        $user->assignRole($superAdmin);

        $this->call([
            TenantPermissionsSeeder::class,
        ]);


    }
}
