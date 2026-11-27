<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
            'name' => 'admin',
            'email' => 'admin@laundry.com',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);
        User::factory()->create([
            'name' => 'Kasir',
            'email' => 'kasir@laundry.com',
            'role' => 'kasir',
            'password' => Hash::make('kasir123'),
        ]);
         User::factory()->create([
            'name' => 'user',
            'email' => 'user@laundry.com',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        $this->call([
            layanan::class,
        ]);
    }
}
