<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', Role::ADMIN)->first();
        $staffRole = Role::where('name', Role::STAFF_GUDANG)->first();
        $managerRole = Role::where('name', Role::MANAGER)->first();
        $viewerRole = Role::where('name', Role::VIEWER)->first();
        $purchasingRole = Role::where('name', Role::PURCHASING)->first();

        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@majujaya.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ]
        );

        // Create staff gudang user
        User::firstOrCreate(
            ['email' => 'staff@majujaya.com'],
            [
                'name' => 'Staff Gudang',
                'password' => Hash::make('password'),
                'role_id' => $staffRole->id,
            ]
        );

        // Create manager user
        User::firstOrCreate(
            ['email' => 'manager@majujaya.com'],
            [
                'name' => 'Manager',
                'password' => Hash::make('password'),
                'role_id' => $managerRole->id,
            ]
        );

        // Create viewer user
        User::firstOrCreate(
            ['email' => 'viewer@majujaya.com'],
            [
                'name' => 'Auditor',
                'password' => Hash::make('password'),
                'role_id' => $viewerRole->id,
            ]
        );

        // Create purchasing user
        User::firstOrCreate(
            ['email' => 'purchasing@majujaya.com'],
            [
                'name' => 'Purchasing Staff',
                'password' => Hash::make('password'),
                'role_id' => $purchasingRole->id,
            ]
        );
    }
}
