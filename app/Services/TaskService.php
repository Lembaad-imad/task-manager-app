<?php

namespace App\Services;

use App\Repositories\TaskRepository;
use App\Models\Task;

class TaskService
{
    protected TaskRepository $taskRepo;

    public function __construct(TaskRepository $taskRepo)
    {
        $this->taskRepo = $taskRepo;
    }

    public function getAllTasksForUser(int $userId)
    {
        return $this->taskRepo->allForUser($userId);
    }

    public function getTaskForUser(Task $task, int $userId): Task
    {
        $this->authorizeTask($task, $userId);
        return $task;
    }


    public function createTask(array $data): Task
    {
        return $this->taskRepo->create($data);
    }


    public function updateTask(Task $task, array $data): Task
    {
        return $this->taskRepo->update($task, $data);
    }

    public function deleteTask(Task $task): void
    {
        $this->taskRepo->delete($task);
    }

   
    public function authorizeTask(Task $task, int $userId)
    {
        if ($task->user_id !== $userId) {
            abort(403, 'Unauthorized action.');
        }
    }
}
