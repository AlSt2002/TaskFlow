@extends('layouts.app')

@section('content')

    <div class="page-header container-fluid">
        <div>
            <h1 class="h3 pt-3">My Tasks</h1>
            <p class="subtitle">Organize and prioritize your work.</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('home') }}" method="GET">
                <label for="project" class="form-label fw-semibold">
                    Project
                </label>

                <select
                    name="project"
                    id="project"
                    class="form-select"
                    onchange="this.form.submit()"
                >
                    <option value="">Select a project</option>

                    @foreach($projects as $p)
                        <option value="{{ $p->id }}"
                            {{ $project?->id == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    @if($project)

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 mb-1">{{ $project->name }}</h2>
                <p class="text-muted mb-0">{{ $tasks->count() }} tasks in this project</p>
            </div>

            <a href="{{ route('projects.tasks.create', $project) }}" class="btn btn-primary">
                + New task
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Task</th>
                        <th>Priority</th>
                        <th>Created</th>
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

                            <td class="text-muted">
                                {{ $task->created_at->format('d M Y') }}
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

                                    <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this task?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <p class="text-muted mb-3">No tasks in this project yet.</p>

                                <a href="{{ route('projects.tasks.create', $project) }}"
                                   class="btn btn-primary">
                                    Create your first task
                                </a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else

        <div class="card shadow-sm text-center py-5">
            <div class="card-body">
                <h2 class="h4">Welcome to TaskFlow</h2>
                <p class="text-muted">Select a project above to see its tasks.</p>

                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                    Create a project
                </a>
            </div>
        </div>

    @endif

@endsection
