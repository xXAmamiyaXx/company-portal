<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Submodule;

class UserSubmoduleSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $submodules = Submodule::all();

        // Simple rule: give each user 4 random submodules
        foreach ($users as $user) {
            $user->submodules()->attach(
                $submodules->random(4)->pluck('id')->toArray(),
                ['granted_at' => now(), 'created_by' => 1]
            );
        }
    }
}
