<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $permissions = [

            // Dashboard
            'dashboard.view',

            // Members
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.role',
            'users.password',
            'users.activate',

            // News
            'news.view',
            'news.create',
            'news.edit',
            'news.delete',
            'news.publish',

            // Articles
            'articles.view',
            'articles.create',
            'articles.edit',
            'articles.delete',
            'articles.publish',

            // Services
            'services.view',
            'services.create',
            'services.edit',
            'services.delete',

            // Projects
            'projects.view',
            'projects.create',
            'projects.edit',
            'projects.delete',

            // Media
            'media.view',
            'media.upload',
            'media.edit',
            'media.delete',

            // SEO
            'seo.view',
            'seo.edit',

            // Website Settings
            'settings.view',
            'settings.edit',

            // Activity Logs
            'activity_logs.view',
        ];

        foreach ($permissions as $permission) {

            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        /*
        |--------------------------------------------------------------------------
        | Employee
        |--------------------------------------------------------------------------
        */

        $employee = Role::firstOrCreate([
            'name' => 'employee',
            'guard_name' => 'web',
        ]);

        $employee->syncPermissions([
            'dashboard.view',

            'news.view',
            'news.create',
            'news.edit',

            'articles.view',
            'articles.create',
            'articles.edit',

            'services.view',
            'services.create',
            'services.edit',

            'projects.view',
            'projects.create',
            'projects.edit',

            'media.view',
            'media.upload',
            'media.edit',
        ]);

        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();
    }
}