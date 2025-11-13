<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'User',
            'email' => 'test@example.com',
            'role' => 'user',
            'password' => bcrypt('123456'),
        ]);
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => bcrypt('123456'),
        ]);
        
        Supplier::factory()->createMany([
            ['name' => 'PT Maju Jaya', 'contact' => '08123456789', 'address' => 'Jakarta'],
            ['name' => 'CV Berkah Abadi', 'contact' => '08567891234', 'address' => 'Bandung'],
            ['name' => 'UD Sumber Makmur', 'contact' => '08234567890', 'address' => 'Surabaya'],
        ]);
    }
}
