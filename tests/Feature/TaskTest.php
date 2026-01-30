<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Events\TaskCreated;
use App\Mail\TaskCreatedMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_task_with_token()
    {
        Event::fake();
        Mail::fake();
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/tasks', [
                'title' => 'New Task',
                'description' => 'Task details',
                'status' => 'pending',
                'due_date' => now()->addDay()->toDateString(),
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'New Task')
            ->assertHeader('Location');

        $this->assertDatabaseHas('tasks', ['title' => 'New Task', 'user_id' => $user->id]);
        Event::assertDispatched(TaskCreated::class);
    }

    public function test_email_is_sent_when_task_is_created()
    {
        Mail::fake();
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/tasks', [
                'title' => 'Email Test Task',
                'status' => 'pending',
            ]);

        Mail::assertSent(TaskCreatedMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email) && $mail->task->title === 'Email Test Task';
        });
    }

    public function test_user_cannot_create_task_without_token()
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'New Task',
        ]);

        $response->assertStatus(401);
    }

    public function test_user_cannot_access_another_user_task()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $task = Task::factory()->for($user2)->create([
            'title' => 'User 2 Task',
            'status' => 'pending',
        ]);

        $token1 = $user1->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token1)
            ->getJson('/api/tasks/' . $task->id);

        $response->assertStatus(403);
    }

    public function test_user_cannot_update_another_user_task()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $task = Task::factory()->for($user2)->create([
            'title' => 'User 2 Task',
            'status' => 'pending',
        ]);

        $token1 = $user1->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token1)
            ->putJson('/api/tasks/' . $task->id, [
                'title' => 'Updated Title',
            ]);

        $response->assertStatus(403);
    }

    public function test_user_cannot_delete_another_user_task()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $task = Task::factory()->for($user2)->create([
            'title' => 'User 2 Task',
            'status' => 'pending',
        ]);

        $token1 = $user1->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token1)
            ->deleteJson('/api/tasks/' . $task->id);

        $response->assertStatus(403);
    }

    public function test_task_due_date_validation()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/tasks', [
                'title' => 'Past Task',
                'due_date' => now()->subDay()->toDateString(),
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['due_date']);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/tasks', [
                'title' => 'Invalid Format Task',
                'due_date' => now()->format('d-m-Y'),
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['due_date']);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/tasks', [
                'title' => 'Today Task',
                'due_date' => now()->toDateString(),
            ]);

        $response->assertStatus(201);
    }
}
