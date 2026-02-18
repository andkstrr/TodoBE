<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    public function getAll()
    {
        return Task::all();
    }

    public function create(array $data)
    {
        return Task::create($data);
    }

    public function findById($id)
    {
        return Task::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $task = $this->findById($id);
        $task->update($data);

        return $task;
    }


    public function delete($id)
    {
        try {
            $task = $this->findById($id);
            return $task->delete();
        } catch (\Exception $e) {
            throw new \Exception('Failed to delete task: ' . $e->getMessage());
        }
    }

    public function search($title)
    {
        return Task::where('title', 'like', '%' . $title . '%')->get();
    }

    public function filters(array $filters)
    {
        $query = Task::query();

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (!empty($filters['due_date'])) {
            $query->whereDate('due_date', $filters['due_date']);
        }

        if (!empty($filters['due_date_sort'])) {
            $sortOrder = $filters['due_date_sort'] === 'desc' ? 'desc' : 'asc';
            $query->orderBy('due_date', $sortOrder);
        }

        if (!empty($filters['search'])) {
            $keyword = strtolower($filters['search']);
            $query->whereRaw('LOWER(title) LIKE ?', ["%{$keyword}%"]);
        }

        return $query->get();
    }

    public function countByStatus()
    {
        return [
            'pending' => Task::where('status', 'pending')->count(),
            'in_progress' => Task::where('status', 'in_progress')->count(),
            'done' => Task::where('status', 'done')->count(),
        ];
    }
}
