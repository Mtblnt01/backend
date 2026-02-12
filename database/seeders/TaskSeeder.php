<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 3 pending tasks with different priorities
        Task::factory()->pending()->highPriority()->create([
            'title' => 'Urgent: Fix production bug',
            'description' => 'Critical bug affecting user login needs immediate attention.',
            'due_date' => now()->addDays(2)->format('Y-m-d'),
        ]);

        Task::factory()->pending()->mediumPriority()->create([
            'title' => 'Update documentation',
            'description' => 'Update API documentation with new endpoints.',
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ]);

        Task::factory()->pending()->lowPriority()->create([
            'title' => 'Research new technologies',
            'description' => 'Explore latest trends in web development.',
            'due_date' => now()->addDays(14)->format('Y-m-d'),
        ]);

        // Create 3 in_progress tasks
        Task::factory()->inProgress()->highPriority()->create([
            'title' => 'Implement user authentication',
            'description' => 'Set up Laravel Sanctum for API authentication.',
            'due_date' => now()->addDays(5)->format('Y-m-d'),
        ]);

        Task::factory()->inProgress()->mediumPriority()->create([
            'title' => 'Design database schema',
            'description' => 'Create migrations for all required tables.',
            'due_date' => now()->addDays(3)->format('Y-m-d'),
        ]);

        Task::factory()->inProgress()->lowPriority()->create([
            'title' => 'Code refactoring',
            'description' => 'Clean up legacy code in older modules.',
            'due_date' => now()->addDays(10)->format('Y-m-d'),
        ]);

        // Create 2 completed tasks
        Task::factory()->completed()->highPriority()->create([
            'title' => 'Setup development environment',
            'description' => 'Configure local development environment with Docker.',
            'due_date' => now()->subDays(5)->format('Y-m-d'),
        ]);

        Task::factory()->completed()->mediumPriority()->create([
            'title' => 'Create project wireframes',
            'description' => 'Design wireframes for main application screens.',
            'due_date' => now()->subDays(3)->format('Y-m-d'),
        ]);

        // Create 2 cancelled tasks
        Task::factory()->cancelled()->mediumPriority()->create([
            'title' => 'Integrate payment gateway',
            'description' => 'Integration postponed due to budget constraints.',
            'due_date' => now()->addDays(15)->format('Y-m-d'),
        ]);

        Task::factory()->cancelled()->lowPriority()->create([
            'title' => 'Mobile app development',
            'description' => 'Project scope changed, mobile app no longer needed.',
            'due_date' => now()->addDays(30)->format('Y-m-d'),
        ]);
    }
}
