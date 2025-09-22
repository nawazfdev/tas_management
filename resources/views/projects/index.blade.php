@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-folder"></i> Projects</h1>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Project
            </a>
        </div>

        @if($projects->count() > 0)
            <div class="row">
                @foreach($projects as $project)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $project->name }}</h5>
                                <p class="card-text">{{ $project->description ?: 'No description' }}</p>
                                <p class="text-muted">
                                    <i class="fas fa-tasks"></i>
                                    {{ $project->tasks->count() }} task(s)
                                </p>
                            </div>
                            <div class="card-footer">
                                <div class="btn-group w-100" role="group">
                                    <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i> View Tasks
                                    </a>
                                    <a href="{{ route('projects.edit', $project) }}"
                                       class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure? This will delete all tasks in this project.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                <h3 class="text-muted">No Projects Yet</h3>
                <p class="text-muted">Create your first project to organize your tasks!</p>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Project
                </a>
            </div>
        @endif
    </div>
</div>
@endsection