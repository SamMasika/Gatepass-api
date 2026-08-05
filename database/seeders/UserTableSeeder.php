<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where([
            'name' => 'Admin',
            'guard_name' => 'api',
        ])->first();

        if (!$adminRole) {
            throw new \Exception('Admin role not found. Run RoleTableSeeder first.');
        }

        //  Use email (unique field) for idempotent seeding
        $user = User::firstOrCreate(
            ['email' => 'admin@nidc.co.tz'], // unique column
            [
                'first_name' => 'Administrator',
                'middle_name' => null,
                'last_name' => 'User',
                'phone'      => '0712345678',
                'password'   => Hash::make('12345678'),
                'status'     => 1,
                'is_password_changed' => true,
            ]
        );

        // Assign role only if missing
        if (!$user->hasRole($adminRole->name)) {
            $user->syncRoles([$adminRole]);
        }

        $this->command->info('Admin seeding completed safely.');
    }
}
