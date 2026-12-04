@extends('layouts.app')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Projects</h1>
            <p class="text-muted mb-0">Manage all your projects.</p>
        </div>

        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            + New project
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Project</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
                </thead>

                <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td>{{ $project->name }}</td>

                        <td class="text-muted">
                            {{ $project->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('projects.show', $project) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>

                                <a href="{{ route('projects.edit', $project) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    Edit
                                </a>

                                <form action="{{ route('projects.destroy', $project) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this project?')">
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
                        <td colspan="3" class="text-center py-5">
                            <p class="text-muted mb-3">You haven't created any projects yet.</p>

                            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                                Create project
                            </a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
