<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Rizky Pratama',
            'email' => 'superadmin@gmail.com',
            'role' => 'Superadmin',
        ]);

        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'admin@gmail.com',
            'role' => 'Admin',
        ]);

        User::factory()->create([
            'name' => 'Siti Aisyah',
            'email' => 'siti.aisyah@gmail.com',
            'role' => 'Admin',
        ]);
    }
}
