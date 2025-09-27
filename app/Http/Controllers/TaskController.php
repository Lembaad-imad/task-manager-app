<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * List all tasks for logged-in user
     */
    public function index(): JsonResponse
    {
        $tasks = $this->taskService->getAllTasksForUser(Auth::id());
        return response()->json($tasks);
    }

    /**
     * Store a new task
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id(); 
        $task = $this->taskService->createTask($data);
        return response()->json($task, 201);
    }

    /**
     * Show a task
     */
    public function show(Task $task): JsonResponse
    {
        $task = $this->taskService->getTaskForUser($task, Auth::id());
        return response()->json($task);
    }

    /**
     * Update a task
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $this->taskService->authorizeTask($task, Auth::id());

        $data = $request->validated();
        $updatedTask = $this->taskService->updateTask($task, $data);

        return response()->json($updatedTask);
    }

    /**
     * Delete a task
     */
    public function destroy(Task $task): JsonResponse
    {
        $this->taskService->authorizeTask($task, Auth::id());
        $this->taskService->deleteTask($task);

        return response()->json(['message' => 'Task deleted']);
    }
}
