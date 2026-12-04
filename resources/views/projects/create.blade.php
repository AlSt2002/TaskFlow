@extends('layouts.app')

@section('content')

    <div class="mb-4">
        <h1 class="h3 mb-1">Create project</h1>
        <p class="text-muted mb-0">Start organizing your work.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="name" class="form-label">Project name</label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Enter project name"
                        value="{{ old('name') }}"
                    >

                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Create project
                    </button>

                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>

@endsection
