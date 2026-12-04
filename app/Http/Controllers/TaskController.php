<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    //
    public function index(Request $request)
    {

        $projects = Project::all();

        $project = Project::find($request->query('project'));

        $tasks = $project ? $project->tasks()->orderBy('priority')->get() : collect();

        return view('tasks.index', compact('projects', 'project', 'tasks'));
    }

    public function create(Project $project)
    {
        return view('tasks.create', compact('project'));
    }

    public function store(Project $project)
    {
        $projects = Project::all();
        $validatedData = request()->validate([
            'name' => 'required|string|max:255',
        ]);

        $maxPriority = $project->tasks()->max('priority');

        $project->tasks()->create([
            'name' => $validatedData['name'],
            'priority' => $maxPriority + 1,
        ]);

        return redirect()->route('home', ['project' => $project->id])->with('success', 'Task created successfully.');
    }

    public function show(Project $project, Task $task)
    {
        return view('tasks.show', compact('project', 'task'));
    }

    public function edit(Project $project, Task $task)
    {
        return view('tasks.edit', compact('project', 'task'));
    }

    public function update(Project $project, Task $task)
    {
        $validatedData = request()->validate([
            'name' => 'required|string|max:255',
        ]);

        $task->update($validatedData);

        return redirect()->route('home', ['project' => $project->id])->with('success', 'Task updated successfully.');
    }

    public function destroy(Project $project, Task $task)
    {
        $task->delete();
        $tasks = $project->tasks()->orderBy('priority')->get();
        foreach ($tasks as $index => $task) {
            $task->update(['priority' => $index + 1]);
        }
        return redirect()->route('home', ['project' => $project->id])->with('success', 'Task deleted successfully.');
    }

    public function reorder(Request $request, Project $project)
    {
        $validated = $request->validate([
            'tasks' => ['required', 'array'],
            'tasks.*' => ['required', 'integer', 'distinct'],
        ]);

        $submittedIds = $validated['tasks'];

        $currentIds = $project->tasks()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        // we sorted the array so that the array comparison in the next line can be done
        $submittedSortedIds = collect($submittedIds)
            ->sort()
            ->values()
            ->all();

        if ($currentIds !== $submittedSortedIds) {
            return response()->json([
                'message' => 'Invalid task ordering.',
            ], 422);
        }

        DB::transaction(function () use ($project, $submittedIds) {
            foreach ($submittedIds as $priority => $taskId) {
                $project->tasks()
                    ->where('id', $taskId)
                    ->update([
                        'priority' => $priority + 1,
                    ]);
            }
        });

        return response()->json([
            'message' => 'Tasks reordered successfully.',
        ]);
    }
}
