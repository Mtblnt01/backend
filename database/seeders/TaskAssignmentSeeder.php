<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all users (excluding admin) and tasks
        $users = User::where('is_admin', false)->get();
        $tasks = Task::all();

        if ($users->isEmpty() || $tasks->isEmpty()) {
            $this->command->warn('No users or tasks found. Please run UserSeeder and TaskSeeder first.');
            return;
        }

        // Assign tasks to users with consistent logic
        foreach ($tasks as $task) {
            // Determine how many users should be assigned based on task status
            $assignmentCount = match($task->status) {
                'pending' => rand(1, 2),      // Pending tasks: 1-2 users
                'in_progress' => rand(1, 3),  // In progress: 1-3 users
                'completed' => rand(1, 2),    // Completed: 1-2 users
                'cancelled' => rand(0, 1),    // Cancelled: 0-1 users
                default => 1,
            };

            if ($assignmentCount === 0) {
                continue;
            }

            // Get random users for this task (without duplication)
            $assignedUsers = $users->random(min($assignmentCount, $users->count()));

            foreach ($assignedUsers as $user) {
                // Create assignment with logic based on task status
                $assignment = TaskAssignment::factory()
                    ->forUser($user)
                    ->forTask($task);

                // Set completed_at based on task status
                if ($task->status === 'completed') {
                    // Completed tasks should have completed_at set
                    $assignment = $assignment->completed();
                } elseif ($task->status === 'in_progress') {
                    // Some in-progress tasks might have partial completion
                    if (rand(0, 100) < 30) { // 30% chance
                        $assignment = $assignment->completed();
                    } else {
                        $assignment = $assignment->notCompleted();
                    }
                } else {
                    // Pending and cancelled tasks are not completed
                    $assignment = $assignment->notCompleted();
                }

                $assignment->create();
            }
        }

        $this->command->info('Task assignments created successfully!');
        $this->command->info('Total assignments: ' . TaskAssignment::count());
    }
}
