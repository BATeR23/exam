<?php

namespace App\Http\Controllers;

use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $task = Task::create([
            'title' => $validated['title'],
            'comp_date' => $validated['comp_date'],
            'author' => $validated['author']
        ]);

        return response()->json([
            'data' => [
                'status' => 'true',
                'task_id' => $task->id,
                'title' => $task->title,
                'comp_date' => $task->comp_date, // Исправлено: было copdate
                'author' => $task->author,
                'created' => date('d.m.Y', strtotime($task->created_at)),
                'updated' => date('d.m.Y', strtotime($task->updated_at))
            ]
        ], 201);
    }

    public function index()
    {
        $tasks = Task::all();
        return response()->json([
            'data' => TaskResource::collection($tasks)
        ], 200);
    }

    public function update(UpdateTaskRequest $request, $id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json([
                'data' => [
                    'status' => 'false',
                    'message' => 'Task not found'
                ]
            ], 404);
        }

        // Обновляем задачу
        $task->update($request->validated());

        return response()->json([
            'data' => [
                'status' => 'true',
                'task_id' => $task->id,
                'title' => $task->title,
                'comp_date' => $task->comp_date,
                'author' => $task->author,
                'created' => date('d.m.Y', strtotime($task->created_at)),
                'updated' => date('d.m.Y', strtotime($task->updated_at)),
                'message' => 'Task updated successfully'
            ]
        ], 200);
    }

    public function destroy($id): JsonResponse
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json([
                'data' => [
                    'status' => 'false',
                    'message' => 'Task not found'
                ]
            ], 404);
        }

        $task->delete();

        return response()->json([
            'data' => [
                'status' => 'true',
                'message' => 'Task deleted successfully'
            ]
        ], 200);
    }
}
