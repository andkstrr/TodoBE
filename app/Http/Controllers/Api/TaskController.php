<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TaskService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    // GET /api/tasks
    public function index()
    {
        $tasks = $this->taskService->getAll();

        return response()->json([
            'message' => 'List of tasks',
            'data' => $tasks
        ], 200);
    }

    // POST /api/tasks
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:pending,in_progress,done',
            'priority' => 'in:low,medium,high',
            'due_date' => 'nullable|date',
            'assigned_to' => 'required|string',
        ]);

        $task = $this->taskService->create($validated);

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }

    // GET /api/tasks/{id}
    public function show(string $id)
    {
        try {
            $task = $this->taskService->findById($id);

            return response()->json([
                'message' => 'Task detail',
                'data' => $task
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Task not found',
            ], 404);
        }
    }

    // PUT /api/tasks/{id}
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:pending,in_progress,done',
            'priority' => 'in:low,medium,high',
            'due_date' => 'nullable|date',
            'assigned_to' => 'required|string',
        ]);

        try {
            $task = $this->taskService->update($id, $validated);
            return response()->json([
                'message' => 'Task updated successfully',
                'data' => $task
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Task not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }


    // DELETE /api/tasks/{id}
    public function destroy(string $id)
    {
        try {
            $deleted = $this->taskService->delete($id);

            return response()->json([
                'message' => 'Task deleted successfully',
                'data' => $deleted
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Task not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // GET /api/tasks/filters
    public function filters(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:pending,in_progress,done',
            'priority' => 'nullable|in:low,medium,high',
            'due_date' => 'nullable|date',
            'due_date_sort' => 'nullable|in:asc,desc',
            'search' => 'nullable|string',
        ]);

        $tasks = $this->taskService->filters($validated);

        if ($tasks->isEmpty()) {
            return response()->json(['message' => 'No tasks found'], 404);
        }

        return response()->json([
            'message' => 'Filtered tasks',
            'data' => $tasks
        ], 200);
    }

    // GET /api/tasks/count
    public function count()
    {
        $counts = $this->taskService->countByStatus();

        return response()->json([
            'message' => 'Task counts by status',
            'data' => $counts
        ], 200);
    }
}
