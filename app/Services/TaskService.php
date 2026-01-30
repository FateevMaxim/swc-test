<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Events\TaskCreated;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public function getUserTasks(User $user): LengthAwarePaginator
    {
        return $user->tasks()->latest()->paginate();
    }

    public function createTask(User $user, array $data): Task
    {
        return DB::transaction(function () use ($user, $data) {
            /** @var Task $task */
            $task = $user->tasks()->create($data);

            event(new TaskCreated($task));

            return $task;
        });
    }

    public function updateTask(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function deleteTask(Task $task): void
    {
        $task->delete();
    }
}
