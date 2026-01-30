<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Mail\TaskCreatedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendTaskNotification implements ShouldQueue
{
    public bool $afterCommit = true;

    /**
     * Handle the event.
     */
    public function handle(TaskCreated $event): void
    {
        Mail::to($event->task->user->email)->send(new TaskCreatedMail($event->task));
    }
}
