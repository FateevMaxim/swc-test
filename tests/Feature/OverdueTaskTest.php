<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use App\Mail\TaskOverdueMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OverdueTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_overdue_command_sends_email_and_marks_as_notified(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create([
            'title' => 'Overdue Task',
            'status' => 'pending',
            'due_date' => now()->subDay()->toDateString(),
        ]);

        $this->artisan('tasks:check-overdue')
            ->expectsOutputToContain('Checked and notified for 1 overdue tasks.')
            ->assertExitCode(0);

        Mail::assertSent(TaskOverdueMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });

        $this->assertNotNull($task->fresh()->notification_sent_at);
    }

    public function test_overdue_command_does_not_send_email_twice(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        Task::factory()->for($user)->create([
            'title' => 'Already Notified Task',
            'status' => 'pending',
            'due_date' => now()->subDay()->toDateString(),
            'notification_sent_at' => now()->subDay(),
        ]);

        $this->artisan('tasks:check-overdue')
            ->expectsOutputToContain('Checked and notified for 0 overdue tasks.')
            ->assertExitCode(0);

        Mail::assertNothingSent();
    }
}
