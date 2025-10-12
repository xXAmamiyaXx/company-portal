<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::insert([
            [
                'name' => 'ACME Corporation',
                'code' => 'ACME',
                'primary_color' => '#3490dc',
                'accent_color' => '#ffcc00',
                'logo_url' => 'https://cdn-icons-png.flaticon.com/512/5137/5137769.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'BETA Industries',
                'code' => 'BETA',
                'primary_color' => '#28a745',
                'accent_color' => '#ffffff',
                'logo_url' => 'https://cdn-icons-png.flaticon.com/512/9941/9941341.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'OMEGA Solutions',
                'code' => 'OMEGA',
                'primary_color' => '#6610f2',
                'accent_color' => '#ffc107',
                'logo_url' => 'https://cdn-icons-png.flaticon.com/512/7293/7293423.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
