<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name'=>'Super Admin',
            'email'=>'super@admin.com',
            'password'=>bcrypt('password'),
            'role_id'=>Role::where('name','super_admin')->first()->id,
            'store_id'=>null
        ]);
        
        $user->assignRole('super_admin');
    }
}
