<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Import live data from URL
        $this->call([
            JsonDataSeeder::class,
        ]);

        // Create a separate admin user for testing
        User::factory()->create([
            'id' => 'test-admin',
            'username' => 'admin',
            'full_name' => 'Test Admin',
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
            'active' => true,
            'password' => bcrypt('password'),
        ]);
    }
}
