<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Create default administrator.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Get Admin Role
        |--------------------------------------------------------------------------
        */

        $adminRole = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Create / Update Admin
        |--------------------------------------------------------------------------
        */

        $admin = User::updateOrCreate(
            [
                'email' => 'admin@ldx.com',
            ],
            [
                'name' => 'LDX Administrator',
                'password' => Hash::make('Admin@123456'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Assign Admin Role
        |--------------------------------------------------------------------------
        */

        $admin->syncRoles([
            $adminRole,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Output
        |--------------------------------------------------------------------------
        */

        $this->command->info('Admin account created successfully.');
        $this->command->info('Email: admin@ldx.com');
        $this->command->info('Password: Admin@123456');
        $this->command->info('Role: admin');
    }
}