@extends('app')

@section('title', 'Task Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Task Details</h5>
                <span class="badge bg-{{ $task->priority_color }}">{{ $task->priority_label }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted">Title</h6>
                        <h4>{{ $task->title }}</h4>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Status</h6>
                        <h4>
                            <span class="badge bg-{{ $task->status_color }}">
                                {{ $task->status_label }}
                            </span>
                        </h4>
                    </div>
                </div>

                @if ($task->description)
                    <div class="mb-3">
                        <h6 class="text-muted">Description</h6>
                        <p class="card bg-light p-3">{{ $task->description }}</p>
                    </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted"><i class="fas fa-calendar"></i> Due Date</h6>
                        <p>{{ $task->due_date->format('d F Y') }} ({{ $task->due_date->format('l') }})</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted"><i class="fas fa-priority"></i> Priority</h6>
                        <p>{{ $task->priority_label }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-muted"><i class="fas fa-calendar-plus"></i> Created</h6>
                        <p>{{ $task->created_at->format('d F Y, h:i A') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted"><i class="fas fa-calendar-check"></i> Last Updated</h6>
                        <p>{{ $task->updated_at->format('d F Y, h:i A') }}</p>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Task
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this task?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete Task
                        </button>
                    </form>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Tasks
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
