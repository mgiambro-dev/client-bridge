<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\Project;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // change in real app
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Client User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // change in real app
            'role' => 'client',
        ]);
        
        User::factory()->create([
            'name' => 'Freelancer User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // change in real app
            'role' => 'freelancer',
        ]);

        User::factory(5)->create(['role' => 'freelancer']);
        User::factory(10)->create(['role' => 'client']);

        Project::factory(10)->create();
        Invoice::factory(20)->create();
    }
}
