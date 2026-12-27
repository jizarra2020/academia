<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create Permissions
        $permissions = [
            'view admin panel',
            'manage settings',
            'view partner panel',
            'manage users',
            'approve courses',
            'create courses',
            'delete content',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Define Roles & Assign Permissions

        // Super Admin (Dios)
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin (Ayudante) - NO settings, NO delete content
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo([
            'view admin panel',
            'manage users',
            'approve courses',
        ]);

        // Partner (Instructor)
        $partner = Role::firstOrCreate(['name' => 'partner']);
        $partner->givePermissionTo([
            'view partner panel',
            'create courses',
        ]);

        // Student (Accesos básicos / Cliente)
        $student = Role::firstOrCreate(['name' => 'student']);
        // No permission assignments by default
    }
}
