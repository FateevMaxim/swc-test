<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Task;
use App\Mail\TaskOverdueMail;
use Illuminate\Support\Facades\Mail;

class CheckOverdueTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:check-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for overdue tasks and notify users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = 0;

        Task::overdue()
            ->with('user')
            ->chunk(100, function ($tasks) use (&$count) {
                foreach ($tasks as $task) {
                    Mail::to($task->user->email)->send(new TaskOverdueMail($task));

                    $task->update(['notification_sent_at' => now()]);
                    $count++;
                }
            });

        $this->info("Checked and notified for {$count} overdue tasks.");
    }
}
