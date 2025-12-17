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
            'name' => 'Dani',
            'email' => 'dani@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Admin'
        ]);
        User::factory()->create([
            'name' => 'Wilson',
            'email' => 'wilson@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Client'
        ]);
        User::factory()->create([
            'name' => 'John',
            'email' => 'john@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Client'
        ]);
        User::factory()->create([
            'name' => 'Albert',
            'email' => 'albert@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Freelancer'
        ]);
        User::factory()->create([
            'name' => 'Regan',
            'email' => 'regan@gmail.com',
            'password' => Hash::make('321456'),
            'role' => 'Freelancer'
        ]);
        $this->call(InputSeeder::class);
    }
}
