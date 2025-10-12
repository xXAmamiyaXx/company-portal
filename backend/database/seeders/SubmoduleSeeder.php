<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Submodule;
use App\Models\Module;

class SubmoduleSeeder extends Seeder
{
    public function run(): void
    {
        $userMgmt = Module::where('code', 'USR_MGMT')->first();
        $companySet = Module::where('code', 'CMP_SET')->first();
        $reports = Module::where('code', 'REP')->first();
        $inventory = Module::where('code', 'INV')->first();
        $orders = Module::where('code', 'ORD')->first();
        $delivery = Module::where('code', 'DLV')->first();

        Submodule::insert([
            // User Management
            ['module_id' => $userMgmt->id, 'name' => 'Users', 'code' => 'USR', 'route' => '/users', 'created_at' => now(), 'updated_at' => now()],
            ['module_id' => $userMgmt->id, 'name' => 'Roles', 'code' => 'ROL', 'route' => '/roles', 'created_at' => now(), 'updated_at' => now()],

            // Company Settings
            ['module_id' => $companySet->id, 'name' => 'Themes', 'code' => 'THM', 'route' => '/themes', 'created_at' => now(), 'updated_at' => now()],
            ['module_id' => $companySet->id, 'name' => 'Branches', 'code' => 'BRN', 'route' => '/branches', 'created_at' => now(), 'updated_at' => now()],

            // Reports
            ['module_id' => $reports->id, 'name' => 'Activity Logs', 'code' => 'LOGS', 'route' => '/logs', 'created_at' => now(), 'updated_at' => now()],
            ['module_id' => $reports->id, 'name' => 'Audit Trail', 'code' => 'AUD', 'route' => '/audit', 'created_at' => now(), 'updated_at' => now()],

            // Inventory
            ['module_id' => $inventory->id, 'name' => 'Products', 'code' => 'PROD', 'route' => '/products', 'created_at' => now(), 'updated_at' => now()],
            ['module_id' => $inventory->id, 'name' => 'Suppliers', 'code' => 'SUPP', 'route' => '/suppliers', 'created_at' => now(), 'updated_at' => now()],

            // Orders
            ['module_id' => $orders->id, 'name' => 'Sales Orders', 'code' => 'ORDS', 'route' => '/orders', 'created_at' => now(), 'updated_at' => now()],
            ['module_id' => $orders->id, 'name' => 'Returns', 'code' => 'RET', 'route' => '/returns', 'created_at' => now(), 'updated_at' => now()],

            // Delivery
            ['module_id' => $delivery->id, 'name' => 'Shipping', 'code' => 'SHIP', 'route' => '/shipping', 'created_at' => now(), 'updated_at' => now()],
            ['module_id' => $delivery->id, 'name' => 'Tracking', 'code' => 'TRCK', 'route' => '/tracking', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
