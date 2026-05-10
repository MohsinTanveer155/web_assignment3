<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 15 sample tasks for demonstration
        Task::factory(15)->create();

        // Create specific test tasks
        Task::factory()->create([
            'title' => 'Complete Laravel Project',
            'description' => 'Build a fully functional to-do list application using Laravel framework',
            'priority' => 'urgent',
            'status' => 'in-progress',
        ]);

        Task::factory()->create([
            'title' => 'Database Design',
            'description' => 'Design database schema with proper relationships',
            'priority' => 'high',
            'status' => 'pending',
        ]);

        Task::factory()->create([
            'title' => 'API Documentation',
            'description' => 'Create comprehensive API documentation',
            'priority' => 'medium',
            'status' => 'completed',
        ]);

        Task::factory()->create([
            'title' => 'Unit Testing',
            'description' => 'Write unit tests for all controller methods',
            'priority' => 'high',
            'status' => 'pending',
        ]);

        Task::factory()->create([
            'title' => 'Frontend Styling',
            'description' => 'Apply Bootstrap and custom CSS for better UI',
            'priority' => 'medium',
            'status' => 'in-progress',
        ]);
    }
}
