<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleTableSeeder extends Seeder
{
    public function run(): void
    {
        // Create or get Admin role (normalized)
        $admin = Role::firstOrCreate(
            ['name' => 'Admin', 'guard_name' => 'api'],
        );
        // Create or get Security Officer role (normalized)
        Role::firstOrCreate(
            ['name' => 'Security Officer', 'guard_name' => 'api'],
        );

        // Assign ALL api permissions safely
        $admin->syncPermissions(
            Permission::where('guard_name', 'api')->get()
        );
    }
}
