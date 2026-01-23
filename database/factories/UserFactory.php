<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name'     => $this->faker->name,
            'email'    => $this->faker->unique()->safeEmail,
            'password' => Hash::make('password'),
            'store_id' => Store::factory(),
            'role_id'  => null,
        ];
    }

    /**
     * BASE ROLE HANDLER
     */
    protected function assignRole(User $user, string $roleName): void
    {
        $role = Role::firstOrCreate(['name' => $roleName]);

        $user->update([
            'role_id' => $role->id,
        ]);

        $user->syncRoles([$roleName]);
    }

    /**
     * KASIR
     */
    public function kasir()
    {
        return $this->afterCreating(function (User $user) {
            $this->assignRole($user, 'kasir');
        });
    }

    /**
     * ADMIN
     */
    public function admin()
    {
        return $this->afterCreating(function (User $user) {
            $this->assignRole($user, 'admin');
        });
    }

    /**
     * SUPER ADMIN
     */
    public function superAdmin()
    {
        return $this->afterCreating(function (User $user) {
            $this->assignRole($user, 'super_admin');
        });
    }

    /**
     * CREATE ALL ROLES (helper)
     */
    public static function createAllRoles(): array
    {
        $store = Store::factory()->create();

        return [
            'kasir' => self::new()->kasir()->create(['store_id' => $store->id]),
            'admin' => self::new()->admin()->create(['store_id' => $store->id]),
            'super_admin' => self::new()->superAdmin()->create(['store_id' => $store->id]),
        ];
    }
}
