<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\System;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = System::where('code', 'ADMIN')->first();
        $ops = System::where('code', 'OPS')->first();

        Module::insert([
            // ADMIN system modules
            ['system_id' => $admin->id, 'name' => 'User Management', 'code' => 'USR_MGMT', 'icon' => 'users', 'created_at' => now(), 'updated_at' => now()],
            ['system_id' => $admin->id, 'name' => 'Company Settings', 'code' => 'CMP_SET', 'icon' => 'settings', 'created_at' => now(), 'updated_at' => now()],
            ['system_id' => $admin->id, 'name' => 'Reports', 'code' => 'REP', 'icon' => 'bar-chart', 'created_at' => now(), 'updated_at' => now()],

            // OPS system modules
            ['system_id' => $ops->id, 'name' => 'Inventory', 'code' => 'INV', 'icon' => 'boxes', 'created_at' => now(), 'updated_at' => now()],
            ['system_id' => $ops->id, 'name' => 'Orders', 'code' => 'ORD', 'icon' => 'shopping-cart', 'created_at' => now(), 'updated_at' => now()],
            ['system_id' => $ops->id, 'name' => 'Delivery', 'code' => 'DLV', 'icon' => 'truck', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
