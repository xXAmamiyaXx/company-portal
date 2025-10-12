<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\System;

class SystemSeeder extends Seeder
{
    public function run(): void
    {
        System::insert([
            ['name' => 'Administration', 'code' => 'ADMIN', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Operations', 'code' => 'OPS', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
