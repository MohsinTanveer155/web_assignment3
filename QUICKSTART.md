# To-Do App - Quick Start Guide

## 🚀 Quick Setup (5 minutes)

### 1. Navigate to Project
```bash
cd "FA23-BSE-004 (Web)"
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Setup Environment
```bash
copy .env.example .env
```

**Edit `.env` file:**
```
APP_KEY=             # Will be generated in next step
DB_CONNECTION=sqlite # Use sqlite for quick start
APP_URL=http://localhost:8000
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Create Database (if using MySQL)
```bash
mysql -u root -p
CREATE DATABASE todo_app;
exit
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Seed Sample Data (Optional)
```bash
php artisan db:seed
```

### 8. Start Server
```bash
php artisan serve
```

**Access at:** http://localhost:8000

---

## 📝 Key Commands

```bash
# Create new migration
php artisan make:migration create_tasks_table

# Create new model
php artisan make:model Task

# Create new controller
php artisan make:controller TaskController

# Rollback migrations
php artisan migrate:rollback

# Reset all migrations
php artisan migrate:reset

# Clear cache
php artisan cache:clear

# Run tests
php artisan test
```

---

## 🔧 Features to Try

1. **Create a Task**: Click "Add New Task" and fill the form
2. **Edit Task**: Click the pencil icon on any task
3. **Delete Task**: Click trash icon (will ask for confirmation)
4. **Filter Tasks**: Use filter buttons at the top
5. **Change Status**: Use the status dropdown on task list
6. **View Details**: Click the eye icon to see full task details

---

## 📂 Important Files

- `app/Models/Task.php` - Task model
- `app/Http/Controllers/TaskController.php` - Main controller
- `routes/web.php` - Application routes
- `resources/views/tasks/index.blade.php` - Main task list view
- `database/migrations/2024_01_01_000000_create_tasks_table.php` - Database schema
- `public/css/style.css` - Custom styling

---

## 🛠️ Troubleshooting

### SQLite Database Error
```bash
# The app will auto-create SQLite database, no extra steps needed
# Or create manually:
touch database/database.sqlite
```

### Permission Denied
```bash
# On Windows, usually not needed
# On Mac/Linux:
chmod -R 755 storage bootstrap/cache
```

### Port 8000 Already In Use
```bash
php artisan serve --port=8001
# Then visit http://localhost:8001
```

---

## 📚 Laravel Concepts Covered

✅ Model-View-Controller (MVC) Pattern
✅ RESTful Resource Routing
✅ Eloquent ORM Queries
✅ Blade Template Engine
✅ Form Validation
✅ Database Migrations
✅ Factories & Seeders
✅ CSRF Protection
✅ Error Handling
✅ Flash Messages

---

## 💡 Tips

- Use `php artisan tinker` to interact with database in real-time
- Check `storage/logs/laravel.log` for error details
- Use Chrome DevTools (F12) to debug JavaScript issues
- Bootstrap classes handle responsive design automatically

---

**Happy Coding! 🎉**
