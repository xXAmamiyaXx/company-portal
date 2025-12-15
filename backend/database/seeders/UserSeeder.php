<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $alpha = Company::where('code', 'ALPHA')->first();
        $beta = Company::where('code', 'BETA')->first();
        $wayne = Company::where('code', 'WAYNE')->first();

        User::insert([
            // ACME USERS
            [
                'username' => 'alice',
                'email' => 'alice@alpha.com',
                'password' => Hash::make('password'),
                'full_name' => 'Alice Johnson',
                'company_id' => $alpha->id,
                'is_active' => true,
                'role' => 'admin', // ✅ Admin for ALPHA
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'dave',
                'email' => 'dave@alpha.com',
                'password' => Hash::make('password'),
                'full_name' => 'Dave Lee',
                'company_id' => $alpha->id,
                'is_active' => true,
                'role' => 'user', // Regular user
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // BETA USERS
            [
                'username' => 'bob',
                'email' => 'bob@beta.com',
                'password' => Hash::make('password'),
                'full_name' => 'Bob Smith',
                'company_id' => $beta->id,
                'is_active' => true,
                'role' => 'admin', // ✅ Admin for BETA
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'emma',
                'email' => 'emma@beta.com',
                'password' => Hash::make('password'),
                'full_name' => 'Emma Davis',
                'company_id' => $beta->id,
                'is_active' => true,
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // WAYNE USERS
            [
                'username' => 'carol',
                'email' => 'carol@wayne.com',
                'password' => Hash::make('password'),
                'full_name' => 'Carol White',
                'company_id' => $wayne->id,
                'is_active' => true,
                'role' => 'admin', // ✅ Admin for OMEGA
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'frank',
                'email' => 'frank@wayne.com',
                'password' => Hash::make('password'),
                'full_name' => 'Frank Miller',
                'company_id' => $wayne->id,
                'is_active' => true,
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
