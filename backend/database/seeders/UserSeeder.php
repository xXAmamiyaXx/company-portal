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
        $acme = Company::where('code', 'ACME')->first();
        $beta = Company::where('code', 'BETA')->first();
        $omega = Company::where('code', 'OMEGA')->first();

        User::insert([
            // ACME USERS
            [
                'username' => 'alice',
                'email' => 'alice@acme.com',
                'password' => Hash::make('password'),
                'full_name' => 'Alice Johnson',
                'company_id' => $acme->id,
                'is_active' => true,
                'role' => 'admin', // ✅ Admin for ACME
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'dave',
                'email' => 'dave@acme.com',
                'password' => Hash::make('password'),
                'full_name' => 'Dave Lee',
                'company_id' => $acme->id,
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

            // OMEGA USERS
            [
                'username' => 'carol',
                'email' => 'carol@omega.com',
                'password' => Hash::make('password'),
                'full_name' => 'Carol White',
                'company_id' => $omega->id,
                'is_active' => true,
                'role' => 'admin', // ✅ Admin for OMEGA
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'frank',
                'email' => 'frank@omega.com',
                'password' => Hash::make('password'),
                'full_name' => 'Frank Miller',
                'company_id' => $omega->id,
                'is_active' => true,
                'role' => 'user',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
