<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository
{
 

    public function allForUser(int $userId)
    {
        return Task::all()->where('user_id', $userId);
    }
  
     public function findForUser(int $id, int $userId): ?Task
     {
         return Task::where('id', $id)->where('user_id', $userId)->first();
     }

   
     public function create(array $data): Task
     {
         return Task::create($data);
     }

   
     public function update(Task $task, array $data): Task
     {
        return tap($task)->update($data);
     }

  
     public function delete(Task $task): void
     {
         $task->delete();
     }
}
