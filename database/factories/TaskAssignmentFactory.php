<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TaskAssignment>
 */
class TaskAssignmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $assignedAt = $this->faker->dateTimeBetween('-30 days', 'now');
        
        return [
            'user_id' => User::factory(),
            'task_id' => Task::factory(),
            'assigned_at' => $assignedAt,
            'completed_at' => null,
        ];
    }

    /**
     * Indicate that the task assignment is completed.
     */
    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            $assignedAt = $attributes['assigned_at'] ?? now()->subDays(rand(1, 30));
            $completedAt = $this->faker->dateTimeBetween($assignedAt, 'now');
            
            return [
                'completed_at' => $completedAt,
            ];
        });
    }

    /**
     * Indicate that the task assignment is not completed.
     */
    public function notCompleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'completed_at' => null,
        ]);
    }

    /**
     * Set the user for this assignment.
     */
    public function forUser(User|int $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user instanceof User ? $user->id : $user,
        ]);
    }

    /**
     * Set the task for this assignment.
     */
    public function forTask(Task|int $task): static
    {
        return $this->state(fn (array $attributes) => [
            'task_id' => $task instanceof Task ? $task->id : $task,
        ]);
    }
}
