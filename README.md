# Laravel To-Do List Management Web Application

A comprehensive task management application built with Laravel, demonstrating modern web development concepts and best practices.

## 📋 Project Overview

This assignment implements a full-featured To-Do List Management Web application using Laravel framework. It showcases key Laravel concepts including:

- **Models and Migrations**: Database schema with proper relationships
- **Controllers**: RESTful resource controllers for CRUD operations
- **Routing**: RESTful routes using Route::resource()
- **Blade Templates**: Server-side templating with data binding
- **Validation**: Comprehensive form validation
- **Database**: Eloquent ORM with relationships and scopes
- **Authentication**: Built-in Laravel security features
- **Factories & Seeders**: Test data generation

## 🎯 Features

### Core Task Management
- ✅ **Create Tasks**: Add new tasks with title, description, due date, priority, and status
- ✅ **Read Tasks**: View all tasks in a clean, organized table format
- ✅ **Update Tasks**: Edit existing tasks and update their information
- ✅ **Delete Tasks**: Remove tasks with confirmation dialog

### Task Organization
- 🏷️ **Priority Levels**: Urgent, High, Medium, Low with color coding
- 📊 **Status Tracking**: Pending, In Progress, Completed
- 📅 **Due Dates**: Date-based task organization
- 🔍 **Filtering**: Filter tasks by priority or status
- 📝 **Descriptions**: Add detailed descriptions to tasks

### User Interface
- 🎨 **Responsive Design**: Works seamlessly on desktop, tablet, and mobile
- 🌟 **Modern UI**: Bootstrap 5 framework with custom styling
- ⚡ **Interactive Elements**: Real-time status updates via AJAX
- 💾 **Form Validation**: Client and server-side validation
- 🔔 **Flash Messages**: Success and error notifications

## 🛠️ Technology Stack

- **Backend**: Laravel 10+
- **Frontend**: Bootstrap 5, HTML5, CSS3, JavaScript
- **Database**: MySQL/SQLite
- **ORM**: Eloquent
- **PHP**: 8.1+

## 📁 Project Structure

```
project/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── TaskController.php      # Task CRUD operations
│   └── Models/
│       └── Task.php                    # Task model with relationships
├── database/
│   ├── migrations/
│   │   └── create_tasks_table.php      # Database table structure
│   ├── factories/
│   │   └── TaskFactory.php             # Test data generation
│   └── seeders/
│       └── DatabaseSeeder.php          # Seed sample data
├── resources/
│   └── views/
│       ├── app.blade.php               # Base layout
│       └── tasks/
│           ├── index.blade.php         # Task list view
│           ├── create.blade.php        # Create task form
│           ├── edit.blade.php          # Edit task form
│           └── show.blade.php          # Task details view
├── routes/
│   └── web.php                         # Application routes
├── public/
│   ├── css/
│   │   └── style.css                   # Custom styles
│   └── js/
│       └── app.js                      # Frontend scripts
├── config/
│   ├── database.php                    # Database configuration
│   └── filesystems.php                 # File storage configuration
└── composer.json                       # PHP dependencies
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL or SQLite
- Node.js (optional, for asset compilation)

### Step-by-Step Setup

1. **Clone or Extract Project**
   ```bash
   cd "FA23-BSE-004 (Web)"
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Configure Environment**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` file and set:
   - `APP_KEY=` - Generate with `php artisan key:generate`
   - `DB_CONNECTION=mysql` (or sqlite)
   - `DB_DATABASE=todo_app`
   - `DB_USERNAME=root`
   - `DB_PASSWORD=`

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed Sample Data (Optional)**
   ```bash
   php artisan db:seed
   ```

7. **Start Development Server**
   ```bash
   php artisan serve
   ```
   Access the application at `http://localhost:8000`

## 📝 Usage

### Creating a Task
1. Click "Add New Task" button
2. Fill in task details:
   - **Title**: Task name (required)
   - **Description**: Detailed description (optional)
   - **Due Date**: When task should be completed (required)
   - **Priority**: Task urgency level (required)
   - **Status**: Current task state (required)
3. Click "Create Task"

### Managing Tasks
- **View**: Click the eye icon to see task details
- **Edit**: Click the pencil icon to modify task
- **Delete**: Click the trash icon to remove task
- **Update Status**: Use the status dropdown to change task status in real-time

### Filtering Tasks
Use filter buttons to view tasks by:
- Priority level (Urgent, High)
- Status (Pending, Completed)
- Or view all tasks

## 🏗️ Laravel Concepts Demonstrated

### 1. **Models**
```php
// app/Models/Task.php
class Task extends Model {
    protected $fillable = ['title', 'description', 'due_date', 'priority', 'status'];
    protected $casts = ['due_date' => 'datetime'];
}
```

### 2. **Migrations**
```php
// Database table structure with proper data types and indexes
Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->enum('priority', ['low', 'medium', 'high', 'urgent']);
    $table->enum('status', ['pending', 'in-progress', 'completed']);
});
```

### 3. **Controllers (RESTful)**
```php
// Resource controller with standard CRUD methods
Route::resource('tasks', TaskController::class);
// Provides: index, create, store, show, edit, update, destroy
```

### 4. **Blade Templates**
```blade
@foreach ($tasks as $task)
    <tr>
        <td>{{ $task->title }}</td>
        <td>{{ $task->due_date->format('d M Y') }}</td>
    </tr>
@endforeach
```

### 5. **Validation**
```php
$validated = $request->validate([
    'title' => 'required|string|max:255',
    'due_date' => 'required|date',
    'priority' => 'required|in:low,medium,high,urgent',
]);
```

### 6. **Routing**
```php
Route::resource('tasks', TaskController::class);  // RESTful routes
Route::patch('tasks/{task}/status', [...]); // Custom AJAX route
```

### 7. **Factories & Seeders**
```php
// Generate test data
Task::factory(15)->create();
```

### 8. **Eloquent ORM**
```php
$tasks = Task::orderBy('created_at', 'desc')->get();
$task->update($validated);
$task->delete();
```

## 🔐 Security Features

- ✅ **CSRF Protection**: Form token validation
- ✅ **Input Validation**: Server-side validation on all inputs
- ✅ **SQL Injection Prevention**: Parameterized queries via Eloquent
- ✅ **XSS Protection**: Blade template escaping

## 📊 Database Schema

### Tasks Table
| Column | Type | Description |
|--------|------|-------------|
| id | Integer (PK) | Unique task identifier |
| title | String(255) | Task name |
| description | Text | Detailed description |
| due_date | DateTime | Task deadline |
| priority | Enum | low, medium, high, urgent |
| status | Enum | pending, in-progress, completed |
| created_at | Timestamp | Creation date |
| updated_at | Timestamp | Last update date |

## 🧪 Testing

### Running Tests
```bash
php artisan test
```

### Manual Testing Scenarios
1. Create a new task and verify it appears in the list
2. Edit a task and confirm changes are saved
3. Delete a task and verify removal
4. Filter tasks by priority and status
5. Verify form validation errors appear
6. Test AJAX status updates

## 🎨 Styling & UI

- **Bootstrap 5**: Responsive grid system and components
- **Custom CSS**: Enhanced styling in `public/css/style.css`
- **Font Awesome**: Icon library for visual elements
- **Color Coding**: 
  - Red: Urgent/Danger priority
  - Orange: Warning priority
  - Blue: Info status
  - Green: Success status

## 📚 Learning Outcomes

This project demonstrates:
1. Full CRUD operations in Laravel
2. RESTful API design principles
3. Blade template engine usage
4. Database design and migrations
5. Form validation and error handling
6. AJAX for real-time updates
7. Responsive web design
8. MVC architecture pattern
9. Object-oriented PHP
10. Database indexing and optimization

## 🔧 Troubleshooting

### Common Issues

**Issue**: "SQLSTATE error when running migrations"
- **Solution**: Ensure database exists and credentials in `.env` are correct
```bash
mysql -u root -p
CREATE DATABASE todo_app;
```

**Issue**: "Class 'App\Models\Task' not found"
- **Solution**: Run composer autoload
```bash
composer dump-autoload
```

**Issue**: "Migration table doesn't exist"
- **Solution**: Run migrations first
```bash
php artisan migrate
```

**Issue**: CSRF token mismatch
- **Solution**: Ensure `<meta name="csrf-token">` is in base layout

## 📞 Support

For questions or issues, refer to:
- [Laravel Documentation](https://laravel.com/docs)
- [Laravel API Documentation](https://laravel.com/api)
- [Blade Template Documentation](https://laravel.com/docs/blade)

## 📄 Assignment Completion

This assignment successfully demonstrates:
- ✅ Laravel framework fundamentals
- ✅ Database design and management
- ✅ RESTful API implementation
- ✅ Dynamic web application development
- ✅ Modern web design practices
- ✅ Form handling and validation
- ✅ Error handling and user feedback
- ✅ Code organization and structure

## 📝 License

This project is created for educational purposes as part of the BSE course assignment.

---

**Created**: 2024
**Framework**: Laravel 10+
**Author**: Assignment Submission - FA23-BSE-004
#   w e b _ a s s i g n m e n t 3  
 #   w e b _ a s s i g n m e n t 3  
 