# Laravel Concepts Applied in To-Do Application

This document explains all major Laravel concepts implemented in this assignment.

---

## 📚 Table of Contents

1. [MVC Architecture](#mvc-architecture)
2. [Routing](#routing)
3. [Controllers](#controllers)
4. [Models](#models)
5. [Views & Blade](#views--blade)
6. [Database & Migrations](#database--migrations)
7. [Validation](#validation)
8. [Eloquent ORM](#eloquent-orm)
9. [Factories & Seeders](#factories--seeders)
10. [Security Features](#security-features)

---

## MVC Architecture

### What is MVC?
MVC stands for **Model-View-Controller** - a design pattern that separates an application into three interconnected components:

```
┌─────────────────────────────────────┐
│         User Interface              │
│         (Blade Views)               │
└──────────────┬──────────────────────┘
               │
       ┌───────┴────────┐
       ▼                ▼
   ┌───────┐        ┌──────────┐
   │ Route │        │Controller│
   └───────┘        └────┬─────┘
       ▲                 │
       │                 ▼
       │            ┌────────┐
       └─────────── │ Model  │
                    └────────┘
```

### In This Project:
- **Model** (`Task.php`): Represents the task entity
- **View** (Blade templates): UI for users
- **Controller** (`TaskController.php`): Logic to handle requests

**Example Flow:**
```
1. User clicks "Create Task" button
2. Request sent to TaskController::create()
3. Controller renders create.blade.php view
4. User fills form and submits
5. Request goes to TaskController::store()
6. Controller validates and saves Task model
7. Redirect to index with success message
```

---

## Routing

### What is Routing?
Routing maps HTTP requests to application code.

### RESTful Routes (Resource Routing)

```php
// In routes/web.php
Route::resource('tasks', TaskController::class);
```

This single line creates 7 routes:

| HTTP Method | URL | Controller Method | Purpose |
|-------------|-----|-------------------|---------|
| GET | `/tasks` | index() | Show all tasks |
| GET | `/tasks/create` | create() | Show create form |
| POST | `/tasks` | store() | Save new task |
| GET | `/tasks/{id}` | show() | Show single task |
| GET | `/tasks/{id}/edit` | edit() | Show edit form |
| PUT/PATCH | `/tasks/{id}` | update() | Update task |
| DELETE | `/tasks/{id}` | destroy() | Delete task |

### Additional Custom Routes

```php
// Filter by priority
Route::get('tasks/filter/priority/{priority}', 
    [TaskController::class, 'filterByPriority']);

// AJAX status update
Route::patch('tasks/{task}/status', 
    [TaskController::class, 'updateStatus']);
```

---

## Controllers

### What are Controllers?
Controllers handle the business logic - they receive requests, interact with models, and return responses.

### TaskController Methods

#### 1. **index()** - List All Tasks
```php
public function index()
{
    $tasks = Task::orderBy('created_at', 'desc')->get();
    return view('tasks.index', compact('tasks'));
}
```
- Fetches tasks from database
- Passes to view for display

#### 2. **create()** - Show Create Form
```php
public function create()
{
    return view('tasks.create');
}
```
- Returns blank form view

#### 3. **store()** - Save New Task
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'due_date' => 'required|date',
        'priority' => 'required|in:low,medium,high,urgent',
        'status' => 'required|in:pending,in-progress,completed',
    ]);
    
    Task::create($validated);
    
    return redirect()->route('tasks.index')
                    ->with('success', 'Task created successfully.');
}
```
- Validates input
- Creates task in database
- Redirects with success message

#### 4. **show()** - Display Task Details
```php
public function show(Task $task)
{
    return view('tasks.show', compact('task'));
}
```
- Shows full task information
- Uses implicit route binding

#### 5. **edit()** - Show Edit Form
```php
public function edit(Task $task)
{
    return view('tasks.edit', compact('task'));
}
```
- Pre-fills form with existing data

#### 6. **update()** - Save Changes
```php
public function update(Request $request, Task $task)
{
    $validated = $request->validate([...]);
    $task->update($validated);
    
    return redirect()->route('tasks.index')
                    ->with('success', 'Task updated successfully.');
}
```
- Validates and updates task

#### 7. **destroy()** - Delete Task
```php
public function destroy(Task $task)
{
    $task->delete();
    
    return redirect()->route('tasks.index')
                    ->with('success', 'Task deleted successfully.');
}
```
- Deletes task from database

---

## Models

### What is a Model?
A Model represents a database table and provides methods to interact with it.

### Task Model Features

#### 1. **Mass Assignment Protection**
```php
protected $fillable = [
    'title',
    'description',
    'due_date',
    'priority',
    'status',
];
```
- Only these columns can be mass assigned
- Protects against security vulnerabilities

#### 2. **Attribute Casting**
```php
protected $casts = [
    'due_date' => 'datetime',
];
```
- Automatically converts `due_date` to Carbon datetime object
- Enables easy date manipulation: `$task->due_date->format('d M Y')`

#### 3. **Accessor Methods**
```php
public function getPriorityLabelAttribute()
{
    return match($this->priority) {
        'urgent' => 'Urgent',
        'high' => 'High',
        'medium' => 'Medium',
        'low' => 'Low',
        default => 'Medium',
    };
}
```
- Converts database value to readable format
- Usage in views: `{{ $task->priority_label }}`

#### 4. **Helper Methods for UI**
```php
public function getPriorityColorAttribute()
{
    return match($this->priority) {
        'urgent' => 'danger',
        'high' => 'danger',
        'medium' => 'warning',
        'low' => 'info',
        default => 'secondary',
    };
}
```
- Returns Bootstrap color class for styling
- Usage: `<span class="badge bg-{{ $task->priority_color }}">`

---

## Views & Blade

### What is Blade?
Blade is Laravel's templating engine - allows you to write PHP-like syntax in HTML.

### Key Blade Features

#### 1. **Template Inheritance**
```blade
@extends('app')        <!-- Inherit base layout -->
@section('title', 'My To-Do List')
@section('content')
    <!-- Page content -->
@endsection
```

**Base Layout** (`app.blade.php`):
```blade
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
</head>
<body>
    @yield('content')
</body>
</html>
```

#### 2. **Data Display**
```blade
<!-- Echo with escaping (safe) -->
{{ $task->title }}

<!-- Echo without escaping (unsafe) -->
{!! $html_content !!}

<!-- Ternary operator -->
{{ $condition ? 'Yes' : 'No' }}

<!-- Null coalescing -->
{{ $task->description ?? 'No description' }}
```

#### 3. **Control Structures**

**If Statements:**
```blade
@if ($task->priority === 'urgent')
    <span class="badge bg-danger">Urgent</span>
@elseif ($task->priority === 'high')
    <span class="badge bg-warning">High</span>
@else
    <span class="badge bg-info">Normal</span>
@endif
```

**Loops:**
```blade
@foreach ($tasks as $task)
    <tr>
        <td>{{ $task->title }}</td>
        <td>{{ $task->due_date->format('d M Y') }}</td>
    </tr>
@endforeach

@forelse ($tasks as $task)
    <!-- Show task -->
@empty
    <p>No tasks found</p>
@endforelse
```

#### 4. **Forms**
```blade
<form action="{{ route('tasks.store') }}" method="POST">
    @csrf  <!-- CSRF token -->
    
    <input type="text" name="title" 
           class="form-control @error('title') is-invalid @enderror" 
           value="{{ old('title') }}" />
    
    @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</form>
```

#### 5. **URL Generation**
```blade
<!-- Named routes -->
<a href="{{ route('tasks.index') }}">All Tasks</a>
<a href="{{ route('tasks.create') }}">Create</a>
<a href="{{ route('tasks.edit', $task) }}">Edit</a>

<!-- Asset URLs -->
<link href="{{ asset('css/style.css') }}" rel="stylesheet">
<script src="{{ asset('js/app.js') }}"></script>
```

---

## Database & Migrations

### What are Migrations?
Migrations are version control for your database - they let you track schema changes.

### Creating Tables

```php
// database/migrations/2024_01_01_000000_create_tasks_table.php

Schema::create('tasks', function (Blueprint $table) {
    $table->id();                    // Auto-incrementing primary key
    $table->string('title');         // VARCHAR
    $table->text('description');     // LONGTEXT, nullable
    $table->dateTime('due_date');    // DATETIME
    $table->enum('priority', [       // ENUM with specific values
        'low', 'medium', 'high', 'urgent'
    ])->default('medium');
    $table->enum('status', [         // ENUM with specific values
        'pending', 'in-progress', 'completed'
    ])->default('pending');
    $table->timestamps();            // created_at, updated_at
    
    // Indexes for faster queries
    $table->index('priority');
    $table->index('status');
    $table->index('due_date');
});
```

### Column Types

| Type | Description | Example |
|------|-------------|---------|
| `string()` | VARCHAR | `$table->string('title')` |
| `text()` | LONGTEXT | `$table->text('description')` |
| `integer()` | INT | `$table->integer('count')` |
| `boolean()` | TINYINT | `$table->boolean('active')` |
| `dateTime()` | DATETIME | `$table->dateTime('due_date')` |
| `date()` | DATE | `$table->date('birth_date')` |
| `enum()` | ENUM | `$table->enum('status', [...])`|
| `timestamps()` | created_at, updated_at | `$table->timestamps()` |

### Running Migrations
```bash
php artisan migrate          # Run all pending migrations
php artisan migrate:refresh  # Rollback and re-run all
php artisan migrate:rollback # Undo last migration batch
```

---

## Validation

### What is Validation?
Validation ensures user input meets requirements before saving to database.

### Server-Side Validation

```php
$validated = $request->validate([
    'title' => 'required|string|max:255',
    'description' => 'nullable|string',
    'due_date' => 'required|date',
    'priority' => 'required|in:low,medium,high,urgent',
    'status' => 'required|in:pending,in-progress,completed',
]);

Task::create($validated);  // Only validated data is passed
```

### Validation Rules

| Rule | Description | Example |
|------|-------------|---------|
| `required` | Field must be present | `'title' => 'required'` |
| `string` | Must be string | `'title' => 'string'` |
| `max:n` | Max length | `'title' => 'max:255'` |
| `nullable` | Can be empty | `'description' => 'nullable'` |
| `date` | Valid date format | `'due_date' => 'date'` |
| `in:a,b,c` | One of values | `'priority' => 'in:low,high'` |
| `email` | Valid email | `'email' => 'email'` |
| `unique:table` | Unique in DB | `'email' => 'unique:users'` |

### Displaying Validation Errors in Views

```blade
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>
@endif

<!-- For specific field -->
@error('title')
    <span class="text-danger">{{ $message }}</span>
@enderror

<!-- Add red border to invalid input -->
<input class="form-control @error('title') is-invalid @enderror" />
```

---

## Eloquent ORM

### What is Eloquent?
Eloquent is Laravel's Object-Relational Mapping (ORM) - makes database queries easy and intuitive.

### Basic Queries

```php
// Get all tasks
$tasks = Task::all();

// Get with conditions
$urgentTasks = Task::where('priority', 'urgent')->get();

// Get one
$task = Task::find(1);

// Get or fail
$task = Task::findOrFail(1);  // Throws 404 if not found

// Create
Task::create(['title' => 'Test', 'priority' => 'high']);

// Update
$task->update(['status' => 'completed']);

// Delete
$task->delete();

// Count
$count = Task::count();
```

### Querying with Conditions

```php
// Single condition
Task::where('priority', 'urgent')->get();

// Multiple conditions
Task::where('priority', 'urgent')
    ->where('status', '!=', 'completed')
    ->get();

// OR condition
Task::where('priority', 'urgent')
    ->orWhere('priority', 'high')
    ->get();

// Order by
Task::orderBy('due_date', 'asc')->get();

// Limit
Task::limit(5)->get();

// Get first
$task = Task::first();
```

### Query Builder Pattern

```php
// Chainable methods
$tasks = Task::where('priority', 'urgent')
            ->where('status', 'pending')
            ->orderBy('due_date', 'asc')
            ->limit(10)
            ->get();
```

---

## Factories & Seeders

### What are Factories?
Factories generate fake data for testing and development.

### TaskFactory

```php
// database/factories/TaskFactory.php
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'due_date' => $this->faker->dateTimeBetween('now', '+1 month'),
            'priority' => $this->faker->randomElement(
                ['low', 'medium', 'high', 'urgent']
            ),
            'status' => $this->faker->randomElement(
                ['pending', 'in-progress', 'completed']
            ),
        ];
    }
    
    // State methods for specific data
    public function urgent(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 'urgent',
        ]);
    }
}
```

### Using Factories

```php
// Generate 1 task
Task::factory()->create();

// Generate 10 tasks
Task::factory(10)->create();

// Generate with specific state
Task::factory()->urgent()->create();

// Generate multiple with states
Task::factory(5)->urgent()->inProgress()->create();
```

### DatabaseSeeder

```php
// database/seeders/DatabaseSeeder.php
public function run(): void
{
    // Generate 15 random tasks
    Task::factory(15)->create();
    
    // Create specific tasks
    Task::factory()->create([
        'title' => 'Complete Laravel Project',
        'priority' => 'urgent',
    ]);
}
```

### Running Seeders

```bash
php artisan db:seed              # Run all seeders
php artisan db:seed --class=TaskSeeder  # Run specific seeder
php artisan migrate:refresh --seed  # Migrate + seed
```

---

## Security Features

### 1. **CSRF Protection**
Cross-Site Request Forgery prevention using tokens.

```blade
<!-- In forms -->
<form action="{{ route('tasks.store') }}" method="POST">
    @csrf
    <!-- Form fields -->
</form>
```

Middleware checks token automatically.

### 2. **Input Validation**
Prevents invalid or malicious data from reaching database.

```php
$request->validate([
    'title' => 'required|max:255',
    'email' => 'email',
]);
```

### 3. **SQL Injection Prevention**
Eloquent uses prepared statements automatically.

```php
// Safe - uses parameter binding
Task::where('title', '=', $userInput)->get();

// Never do this (vulnerable):
// $tasks = DB::select("SELECT * FROM tasks WHERE title = '$userInput'");
```

### 4. **XSS (Cross-Site Scripting) Prevention**
Blade escapes HTML by default.

```blade
<!-- Escaped automatically (safe) -->
{{ $task->title }}

<!-- Only use if you trust the content -->
{!! $html_content !!}
```

### 5. **Mass Assignment Protection**
Protects against unauthorized data modification.

```php
// Only fillable fields can be mass assigned
protected $fillable = ['title', 'description', ...];

// This is safe
Task::create($request->validated());

// This would ignore extra fields
Task::create(['title' => 'Test', 'hacked_field' => 'value']);
```

### 6. **Authentication & Authorization**
(Can be added later for multi-user support)

```php
// Example for future enhancement:
public function destroy(Task $task)
{
    $this->authorize('delete', $task);  // Check permissions
    $task->delete();
}
```

---

## 📊 Data Flow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                    User Interface (Blade)                   │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │ index.blade  │  │ create.blade │  │ edit.blade   │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└────────────────────┬────────────────────────────────────────┘
                     │ HTTP Request
                     ▼
┌─────────────────────────────────────────────────────────────┐
│              Router (routes/web.php)                        │
│         Maps URL to Controller Method                       │
└────────────────────┬────────────────────────────────────────┘
                     │
                     ▼
┌─────────────────────────────────────────────────────────────┐
│        Controller (TaskController.php)                      │
│  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐      │
│  │  index() │ │ store()  │ │update()  │ │destroy() │      │
│  └────┬─────┘ └────┬─────┘ └────┬─────┘ └────┬─────┘      │
└───────┼─────────────┼─────────────┼─────────────┼───────────┘
        │             │             │             │
        └─────────┬───┴─────────┬───┴─────────────┘
                  │             │
                  ▼             ▼
        ┌──────────────────────────────┐
        │  Model (Task.php)            │
        │  ┌──────────────────────┐    │
        │  │  Eloquent ORM        │    │
        │  │  - Relationships     │    │
        │  │  - Scopes            │    │
        │  │  - Accessors         │    │
        │  └──────────────────────┘    │
        └──────────────┬───────────────┘
                       │
                       ▼
        ┌──────────────────────────────┐
        │  Database (MySQL/SQLite)     │
        │  tasks table                 │
        │  - id, title, status, etc.   │
        └──────────────────────────────┘
```

---

## 🎯 Summary

This Laravel To-Do application demonstrates:

✅ **MVC Architecture** - Separation of concerns
✅ **RESTful Routing** - Clean, predictable API
✅ **Eloquent ORM** - Easy database interactions
✅ **Blade Templating** - Dynamic HTML generation
✅ **Database Migrations** - Version-controlled schema
✅ **Form Validation** - Secure data input
✅ **Security Features** - CSRF, XSS, SQL injection protection
✅ **Testing Data** - Factories and seeders for development
✅ **Best Practices** - Clean, maintainable code

---

**Happy Learning! 📚**
