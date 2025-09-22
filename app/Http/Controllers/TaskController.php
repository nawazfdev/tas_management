<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $projectId = $request->get('project_id');
        $projects = Project::all();

        $tasks = Task::with('project')
            ->when($projectId, function ($query, $projectId) {
                return $query->where('project_id', $projectId);
            })
            ->orderBy('priority')
            ->get();

        return view('tasks.index', compact('tasks', 'projects', 'projectId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id'
        ]);

        $maxPriority = Task::where('project_id', $request->project_id)->max('priority') ?? 0;

        Task::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'priority' => $maxPriority + 1
        ]);

        return redirect()->route('tasks.index', ['project_id' => $request->project_id]);
    }

    public function edit(Task $task)
    {
        $projects = Project::all();
        return view('tasks.edit', compact('task', 'projects'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'nullable|exists:projects,id'
        ]);

        $task->update($request->only(['name', 'project_id']));

        return redirect()->route('tasks.index', ['project_id' => $task->project_id]);
    }

    public function destroy(Task $task)
    {
        $projectId = $task->project_id;
        $task->delete();

        return redirect()->route('tasks.index', ['project_id' => $projectId]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'tasks' => 'required|array',
            'tasks.*.id' => 'required|exists:tasks,id',
            'tasks.*.priority' => 'required|integer|min:1'
        ]);

        foreach ($request->tasks as $taskData) {
            Task::where('id', $taskData['id'])->update(['priority' => $taskData['priority']]);
        }

        return response()->json(['success' => true]);
    }
}
