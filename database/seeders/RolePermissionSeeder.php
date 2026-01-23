<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // 1️⃣ Buat Permissions
        $permissions = [
            'level-store',
            'manage-store',
            'manage-user',
            'manage-product',
            'view-product',
            'sell-product',
            'view-report',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $kasir      = Role::firstOrCreate(['name' => 'kasir']);
        $superAdmin->syncPermissions(['level-store','manage-store']);
        $admin->syncPermissions(['manage-user','manage-product','view-report']);
        $kasir->syncPermissions(['view-product','sell-product','view-report']);

    }
}

