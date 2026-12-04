@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $task->name }}</h1>
            <p class="text-muted mb-0">Task details</p>
        </div>

        <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
           class="btn btn-primary">
            Edit task
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="mb-4">
                <h6 class="text-muted">Project</h6>
                <p class="mb-0">{{ $project->name }}</p>
            </div>

            <div class="mb-4">
                <h6 class="text-muted">Priority</h6>
                <span class="badge bg-primary">{{ $task->priority }}</span>
            </div>

            <div class="mb-4">
                <h6 class="text-muted">Created</h6>
                <p class="mb-0">{{ $task->created_at->format('d M Y, H:i') }}</p>
            </div>

            <div class="mb-4">
                <h6 class="text-muted">Last updated</h6>
                <p class="mb-0">{{ $task->updated_at->format('d M Y, H:i') }}</p>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('home', ['project' => $project->id]) }}"
                   class="btn btn-outline-secondary">
                    Back to tasks
                </a>

                <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this task?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger">
                        Delete task
                    </button>
                </form>
            </div>

        </div>
    </div>

@endsection
