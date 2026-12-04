@extends('layouts.app')

@section('content')

    <div class="mb-4">
        <h1 class="h3 mb-1">Edit task</h1>
        <p class="text-muted mb-0">Update your task details.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <p class="text-muted mb-4">
                Project: <strong>{{ $project->name }}</strong>
            </p>

            <form action="{{ route('projects.tasks.update', [$project, $task]) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="form-label">Task name</label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $task->name) }}"
                    >

                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Save changes
                    </button>

                    <a href="{{ route('home', ['project' => $project->id]) }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

@endsection
