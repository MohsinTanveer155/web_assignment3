@extends('app')

@section('title', 'My To-Do List')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="display-5">
            <i class="fas fa-list-check"></i> My To-Do List
        </h1>
        <p class="text-muted">Manage your tasks efficiently</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-lg">
            <i class="fas fa-plus"></i> Add New Task
        </a>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="btn-group" role="group">
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">All Tasks</a>
            <a href="{{ route('tasks.filter.priority', 'urgent') }}" class="btn btn-outline-danger">Urgent</a>
            <a href="{{ route('tasks.filter.priority', 'high') }}" class="btn btn-outline-warning">High</a>
            <a href="{{ route('tasks.filter.status', 'pending') }}" class="btn btn-outline-info">Pending</a>
            <a href="{{ route('tasks.filter.status', 'completed') }}" class="btn btn-outline-success">Completed</a>
        </div>
    </div>
</div>

<!-- Tasks Table -->
@if ($tasks->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Due Date</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>
                            <strong>{{ $task->title }}</strong>
                            @if ($task->description)
                                <br>
                                <small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            <i class="fas fa-calendar"></i>
                            {{ $task->due_date->format('d M Y') }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $task->priority_color }}">
                                {{ $task->priority_label }}
                            </span>
                        </td>
                        <td>
                            <select class="form-select form-select-sm status-select" 
                                    data-task-id="{{ $task->id }}" 
                                    data-current-status="{{ $task->status }}">
                                <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in-progress" {{ $task->status === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('tasks.show', $task) }}" 
                                   class="btn btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('tasks.edit', $task) }}" 
                                   class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" 
                                      class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-inbox fa-3x mb-3"></i>
        <h5>No tasks yet!</h5>
        <p class="mb-3">Start by creating your first task.</p>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create First Task
        </a>
    </div>
@endif
@endsection

@section('js')
<script>
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const taskId = this.dataset.taskId;
        const newStatus = this.value;
        
        fetch(`/tasks/${taskId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Optional: Show toast notification
                console.log('Status updated successfully');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to update status');
            // Revert the select
            this.value = this.dataset.currentStatus;
        });
    });
});
</script>
@endsection
