<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Task;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase; // 👈 resets database before each test

    // Helper - creates a user and returns auth token
    private function getToken(): string
    {
        $user = User::factory()->create();
        $token = $user->createToken('api-token')->plainTextToken;
        return $token;
    }

    // Test 1 - GET /api/tasks returns empty array
    public function test_can_get_all_tasks(): void
    {
        $token = $this->getToken();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept'        => 'application/json'
        ])->get('/api/tasks');

        $response->assertStatus(200);
    }

    // Test 2 - POST /api/tasks creates a task
    public function test_can_create_task(): void
    {
        $token = $this->getToken();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept'        => 'application/json'
        ])->postJson('/api/tasks', [
            'title' => 'Buy groceries',
            'done'  => false
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['title' => 'Buy groceries']);
    }

    // Test 3 - GET /api/tasks without token returns 401
    public function test_unauthenticated_user_cannot_get_tasks(): void
    {
        $response = $this->withHeaders([
            'Accept' => 'application/json'
        ])->get('/api/tasks');

        $response->assertStatus(401);
    }

    // Test 4 - DELETE /api/tasks/{id} deletes a task
//     public function test_can_delete_task(): void
//     {
//         $token = $this->getToken();

//         $task = Task::factory()->create();

//         $response = $this->withHeaders([
//             'Authorization' => 'Bearer ' . $token,
//             'Accept'        => 'application/json'
//         ])->delete('/api/tasks/' . $task->id);

//         $response->assertStatus(204)
//                  ->assertJsonFragment(['message' => 'Task deleted successfully']);
//     }

        // Test 4 - DELETE /api/tasks/{id} deletes a task
        public function test_can_delete_task(): void
        {
            $token = $this->getToken();

            $task = Task::factory()->create();

            $response = $this->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept'        => 'application/json'
            ])->delete('/api/tasks/' . $task->id);

            $response->assertStatus(204); // 👈 changed from 200 to 204
        }
}