@extends('layouts.app')

@section('content')

    <div class="mb-4">
        <h1 class="h3 mb-1">Create task</h1>
        <p class="text-muted mb-0">Add a new task to your project.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <p class="text-muted mb-4">
                Project: <strong>{{ $project->name }}</strong>
            </p>

            <form action="{{ route('projects.tasks.store', $project) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="name" class="form-label">Task name</label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="What needs to be done?"
                        value="{{ old('name') }}"
                    >

                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Create task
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
