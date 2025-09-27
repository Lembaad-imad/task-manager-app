<?php

namespace App\Observers;

use App\Events\TaskCreated;
use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    public function created(Task $task)
    {
          Log::info('TaskObserver: Task created', ['task' => $task->toArray()]);
        event(new TaskCreated($task));
    }
}
