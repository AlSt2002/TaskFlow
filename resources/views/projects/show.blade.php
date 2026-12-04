@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $project->name }}</h1>
            <p class="text-muted mb-0">Project overview</p>
        </div>

        <a href="{{ route('projects.tasks.create', $project) }}" class="btn btn-primary">
            + New task
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="mb-4">
                <h6 class="text-muted">Created</h6>
                <p class="mb-0">{{ $project->created_at->format('d M Y, H:i') }}</p>
            </div>

            <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-secondary">
                Edit project
            </a>
        </div>
    </div>

    <div class="mb-3">
        <h2 class="h4 mb-1">Tasks</h2>
        <p class="text-muted mb-0">{{ $project->tasks->count() }} tasks</p>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Task</th>
                    <th>Priority</th>
                    <th>Actions</th>
                </tr>
                </thead>

                <tbody class="scrollable-list" data-reorder-url="{{ route('projects.tasks.reorder', $project) }}">
                @forelse($tasks as $task)
                    <tr data-id="{{ $task->id }}">
                        <td>{{ $task->name }}</td>

                        <td>
                                <span class="badge bg-primary task-priority">
                                    {{ $task->priority }}
                                </span>
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>

                                <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-5">
                            <p class="text-muted mb-3">No tasks yet.</p>

                            <a href="{{ route('projects.tasks.create', $project) }}"
                               class="btn btn-primary">
                                Create task
                            </a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
