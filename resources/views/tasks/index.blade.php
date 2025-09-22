@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-tasks"></i> Tasks</h1>
            <a href="{{ route('projects.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-folder"></i> Manage Projects
            </a>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <form method="GET" action="{{ route('tasks.index') }}" class="mb-3">
                    <div class="input-group">
                        <select name="project_id" class="form-select" onchange="this.form.submit()">
                            <option value="">All Projects</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add New Task</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Task name" required>
                        </div>
                        <div class="col-md-4">
                            <select name="project_id" class="form-select">
                                <option value="">No Project</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" {{ $projectId == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> Add
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Task List
                    @if($projectId)
                        - {{ $projects->find($projectId)->name ?? 'Unknown Project' }}
                    @endif
                    <small class="text-muted">(Drag and drop to reorder)</small>
                </h5>
            </div>
            <div class="card-body">
                @if($tasks->count() > 0)
                    <ul id="task-list" class="sortable">
                        @foreach($tasks as $task)
                            <li data-id="{{ $task->id }}" class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="task-priority">#{{ $task->priority }}</span>
                                    <strong>{{ $task->name }}</strong>
                                    @if($task->project)
                                        <span class="badge bg-info ms-2">{{ $task->project->name }}</span>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this task?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No tasks found. Create your first task above!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Setup CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Make task list sortable
    $("#task-list").sortable({
        placeholder: "ui-state-highlight",
        update: function(event, ui) {
            let tasks = [];
            $('#task-list li').each(function(index) {
                tasks.push({
                    id: $(this).data('id'),
                    priority: index + 1
                });
            });

            // Update priorities in the UI immediately
            $('#task-list li').each(function(index) {
                $(this).find('.task-priority').text('#' + (index + 1));
            });

            // Send AJAX request to update server
            $.ajax({
                url: '{{ route("tasks.reorder") }}',
                method: 'POST',
                data: {
                    tasks: tasks
                },
                success: function(response) {
                    if (response.success) {
                        // Show success message briefly
                        let alertHtml = '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                                       'Tasks reordered successfully!' +
                                       '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                                       '</div>';
                        $('.container').prepend(alertHtml);

                        // Auto-dismiss after 3 seconds
                        setTimeout(function() {
                            $('.alert').alert('close');
                        }, 3000);
                    }
                },
                error: function(xhr) {
                    alert('Error updating task order. Please refresh the page.');
                    location.reload();
                }
            });
        }
    });

    // Make list items look draggable
    $("#task-list").disableSelection();
});
</script>
@endpush