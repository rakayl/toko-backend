<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Passport\Passport;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpRolesAndPermissions();
    }
    protected function actingAsUser(User $user): void
    {
        Passport::actingAs($user);
    }

    /**
     * Setup roles & permissions for testing
     */
    protected function setUpRolesAndPermissions(): void
    {
        $permissions = [
            'level-store',
            'manage-store',
            'manage-user',
            'manage-product',
            'view-product',
            'sell-product',
            'view-report',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $kasir      = Role::firstOrCreate(['name' => 'kasir']);

        $superAdmin->syncPermissions(['level-store', 'manage-store']);
        $admin->syncPermissions(['manage-user', 'manage-product', 'view-report']);
        $kasir->syncPermissions(['view-product', 'sell-product', 'view-report']);
    }
}
