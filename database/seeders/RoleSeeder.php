<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => Role::ADMIN,
                'description' => 'Administrator with full system access',
            ],
            [
                'name' => Role::STAFF_GUDANG,
                'description' => 'Warehouse staff - can create transactions and view reports',
            ],
            [
                'name' => Role::MANAGER,
                'description' => 'Manager/Supervisor - can approve transactions and view all reports',
            ],
            [
                'name' => Role::VIEWER,
                'description' => 'Viewer/Auditor - read-only access to all data and reports',
            ],
            [
                'name' => Role::PURCHASING,
                'description' => 'Purchasing staff - can manage suppliers and create inbound transactions',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}
