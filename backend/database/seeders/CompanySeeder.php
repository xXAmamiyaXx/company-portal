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
                'name' => 'ALPHA Corporation',
                'code' => 'ALPHA',
                'primary_color' => '#1a518dff', // Dark Blue
                'accent_color' => '#d4af37',  // Gold
                'logo_url' => 'https://cdn-icons-png.flaticon.com/512/5137/5137769.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'BETA Industries',
                'code' => 'BETA',
                'primary_color' => '#003d2e', // Dark Green
                'accent_color' => '#a8c686',  // Light green accent
                'logo_url' => 'https://cdn-icons-png.flaticon.com/512/9941/9941341.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'WAYNE Enterprises',
                'code' => 'WAYNE',
                'primary_color' => '#000000', // Pure black
                'accent_color' => '#bdb8b8ff',  // gray
                'logo_url' => 'https://www.freepnglogos.com/uploads/w-letter-logo-png/w-letter-letter-designed-musiquedesign-brandcrowd-20.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
