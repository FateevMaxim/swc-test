<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);


        Task::factory()->count(5)->for($user)->create(['status' => 'pending']);
        Task::factory()->count(5)->for($user)->create(['status' => 'completed']);

        Task::factory()->count(3)->for($user)->create([
            'status' => 'pending',
            'due_date' => now()->subDays(2),
            'notification_sent_at' => null
        ]);
    }
}
