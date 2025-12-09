<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Task;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1️⃣ Specific user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
        ]);

        // 2️⃣ Random factory users
        $users = User::factory(5)->create(); // Creates 5 users

        // Include the specific user in the collection for tasks
        $allUsers = User::all();

        // 3️⃣ Create tasks for each user
        foreach ($allUsers as $user) {
            Task::factory()->count(3)->create([
                'user_id' => $user->id,
            ]);
        }
    }
}
