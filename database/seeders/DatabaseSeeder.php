<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create regular user
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Create additional users
        \App\Models\User::factory(5)->create();

        // Create tasks for users
        $users = \App\Models\User::all();
        foreach ($users as $user) {
            \App\Models\Task::factory(rand(3, 8))->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
