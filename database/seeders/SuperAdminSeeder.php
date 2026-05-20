<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Create role
        $role = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'admin',
        ]);

        // Create admin
        $admin = Admin::firstOrCreate(
            [
                'email' => 'admin@example.com',
            ],
            [
                'role' => 'super-admin',
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'username' => 'superadmin',
                'password' => Hash::make('password123'),
                'calling_code' => '+88',
                'phone' => '01700000000',
                'phone_verify' => 1,
                'status' => 1,
            ]
        );

        // Assign role
        $admin->syncRoles([$role]);
    }
    
}
