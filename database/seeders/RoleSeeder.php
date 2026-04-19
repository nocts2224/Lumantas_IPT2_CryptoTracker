<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Permissions
        $permissions = [
            'manage coins',
            'manage users',
            'create transactions',
            'view all transactions',
            'view reports',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Admin: everything
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->syncPermissions(Permission::all());

        // Trader: can transact and see reports
        $trader = Role::firstOrCreate(['name' => 'Trader']);
        $trader->syncPermissions(['create transactions', 'view reports']);

        // Viewer: read-only
        $viewer = Role::firstOrCreate(['name' => 'Viewer']);
        $viewer->syncPermissions(['view reports']);
    }
}
