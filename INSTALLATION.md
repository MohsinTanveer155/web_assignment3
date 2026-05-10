# 🚀 Installation & Deployment Guide

## Complete Setup Instructions

This guide walks you through setting up and running the Laravel To-Do List Management application.

---

## 📋 Prerequisites

Before starting, ensure you have installed:

- **PHP 8.1+** - [Download](https://www.php.net/downloads)
- **Composer** - [Download](https://getcomposer.org/download/)
- **MySQL 5.7+** (or use SQLite) - [Download](https://www.mysql.com/downloads/)
- **Git** (optional) - [Download](https://git-scm.com/)

### Verify Installation

```bash
# Check PHP version
php -v

# Check Composer version
composer -V

# Check MySQL (if installed)
mysql --version
```

---

## 🔧 Step-by-Step Setup

### Step 1: Navigate to Project Directory

```bash
cd "FA23-BSE-004 (Web)"
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

This installs:
- Laravel framework
- All required packages
- Autoloader

**Expected Output**: `Loading composer repositories` → `Installing dependencies`

### Step 3: Configure Environment

#### Option A: Using Terminal

```bash
# Windows
copy .env.example .env

# Mac/Linux
cp .env.example .env
```

#### Option B: Manual
1. Copy `.env.example` to `.env`
2. Open `.env` in text editor
3. Modify as needed

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

This sets `APP_KEY` in `.env` for encryption.

**Output**: `Application key set successfully.`

### Step 5: Configure Database

#### Option A: SQLite (Easiest - No Setup Required)

Edit `.env`:
```
DB_CONNECTION=sqlite
```

SQLite database will auto-create on first migration.

#### Option B: MySQL

1. **Create database**:
```bash
mysql -u root -p
CREATE DATABASE todo_app;
exit
```

2. **Update .env**:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_app
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 6: Run Migrations

```bash
php artisan migrate
```

This creates the `tasks` table in the database.

**Output**: 
```
Migration table created successfully.
Migrated:  2024_01_01_000000_create_tasks_table
```

### Step 7: Seed Sample Data (Optional)

```bash
php artisan db:seed
```

Creates 20 sample tasks for demonstration.

**Output**:
```
Seeding: Database\Seeders\DatabaseSeeder
Seeded:  Database\Seeders\DatabaseSeeder (X.XXs)
```

### Step 8: Start Development Server

```bash
php artisan serve
```

**Expected Output**:
```
Laravel development server started: http://127.0.0.1:8000
```

### Step 9: Access Application

Open your browser and go to:
```
http://localhost:8000
```

You should see the To-Do List with sample tasks!

---

## 🔀 Common Port Issues

If port 8000 is already in use:

```bash
# Use a different port
php artisan serve --port=8001
php artisan serve --port=8002

# Then access at http://localhost:8001
```

---

## 📝 Testing the Application

### Test 1: Create Task

1. Click "Add New Task"
2. Fill in form:
   - Title: "Test Task"
   - Description: "This is a test"
   - Due Date: Select a date
   - Priority: "High"
   - Status: "Pending"
3. Click "Create Task"
4. Verify task appears in list

### Test 2: Update Task

1. Click pencil icon on any task
2. Edit information
3. Click "Update Task"
4. Verify changes appear

### Test 3: Change Status

1. On task list, click status dropdown
2. Select different status
3. Status changes without page reload (AJAX)

### Test 4: Filter Tasks

1. Click filter buttons (Urgent, High, Pending, etc.)
2. Verify list filters correctly
3. Click "All Tasks" to reset

### Test 5: Delete Task

1. Click trash icon
2. Confirm deletion
3. Task disappears from list

---

## 📁 Project File Structure Verification

After setup, your directory should look like:

```
FA23-BSE-004 (Web)/
├── app/
│   ├── Models/
│   │   └── Task.php
│   └── Http/Controllers/
│       └── TaskController.php
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── resources/views/
│   ├── app.blade.php
│   └── tasks/
│       ├── index.blade.php
│       ├── create.blade.php
│       ├── edit.blade.php
│       └── show.blade.php
├── routes/
│   └── web.php
├── public/
│   ├── css/style.css
│   └── js/app.js
├── config/
│   ├── database.php
│   └── filesystems.php
├── .env              ← Auto-generated
├── .env.example
├── .gitignore
├── README.md
├── CONCEPTS.md
├── QUICKSTART.md
├── PROJECT_FILES.md
├── INSTALLATION.md
├── composer.json
└── setup.sh
```

---

## 🔐 Security Checks

Before deployment, verify:

- ✅ `.env` file is in `.gitignore`
- ✅ `APP_KEY` is generated and set
- ✅ `APP_DEBUG=false` in production
- ✅ Database credentials are secure
- ✅ File permissions are correct (755 for storage)

---

## 🐛 Troubleshooting

### Error: "SQLSTATE[HY000]: General error: 1 unable to open database file"

**Solution**: SQLite database file can't be created or accessed

```bash
# Create database directory
mkdir -p database

# Create SQLite file
touch database/database.sqlite

# Set permissions (Mac/Linux)
chmod 644 database/database.sqlite
```

### Error: "Class 'App\Models\Task' not found"

**Solution**: Composer autoloader not updated

```bash
composer dump-autoload
```

### Error: "no such table: tasks"

**Solution**: Migrations not run yet

```bash
php artisan migrate
```

### Error: "Connection refused" (MySQL)

**Solution**: MySQL not running or wrong credentials

```bash
# Check MySQL is running
mysql -u root -p
# If error, start MySQL service

# Windows
net start MySQL80

# Mac
brew services start mysql

# Linux
sudo service mysql start
```

### Error: "CSRF token mismatch"

**Solution**: Form CSRF token missing or invalid

- Ensure `@csrf` is in forms
- Clear browser cache (Ctrl+Shift+Delete)
- Clear Laravel cache: `php artisan cache:clear`

### Error: "Port 8000 is already in use"

**Solution**: Use different port

```bash
php artisan serve --port=8001
```

### Blank page or 500 error

**Solution**: Check error log

```bash
# View last errors
tail -f storage/logs/laravel.log

# On Windows (PowerShell)
Get-Content storage\logs\laravel.log -Tail 50
```

---

## 🧹 Maintenance Commands

### Clear Cache

```bash
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:clear
```

### Reset Database

```bash
# Rollback all migrations
php artisan migrate:rollback

# Re-run migrations
php artisan migrate

# Seed again
php artisan db:seed
```

### Complete Database Reset

```bash
php artisan migrate:refresh --seed
```

### Clear Everything

```bash
php artisan migrate:fresh --seed
```

---

## 📚 Useful Laravel Commands

| Command | Purpose |
|---------|---------|
| `php artisan serve` | Start dev server |
| `php artisan migrate` | Run migrations |
| `php artisan migrate:rollback` | Undo migrations |
| `php artisan db:seed` | Seed database |
| `php artisan tinker` | Interactive shell |
| `php artisan route:list` | Show all routes |
| `php artisan storage:link` | Link public storage |
| `php artisan key:generate` | Generate APP_KEY |
| `php artisan test` | Run tests |

---

## 🌐 Deployment

### For Production Deployment:

1. **Set Laravel to production**:
   ```
   APP_ENV=production
   APP_DEBUG=false
   ```

2. **Use environment-specific settings**:
   ```
   .env.production
   ```

3. **Run optimization**:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. **Set proper permissions**:
   ```bash
   chmod -R 755 storage
   chmod -R 755 bootstrap/cache
   ```

5. **Use web server** (Apache/Nginx, not php artisan)

---

## 📞 Getting Help

If you encounter issues:

1. **Check Laravel Documentation**: https://laravel.com/docs
2. **View Application Logs**: `storage/logs/laravel.log`
3. **Use Laravel Tinker**: `php artisan tinker`
4. **Check Blade Errors**: View page source in browser
5. **Debug with dd()**: `dd($variable)` in controller

---

## ✅ Verification Checklist

After setup, verify:

- ✅ Application runs at http://localhost:8000
- ✅ Task list is visible
- ✅ Can create new tasks
- ✅ Can edit existing tasks
- ✅ Can delete tasks
- ✅ Can filter by priority/status
- ✅ Status updates without page reload
- ✅ Form validation works
- ✅ Database is populated
- ✅ No console errors (F12 → Console)

---

## 🎉 Success!

If all checks pass, your installation is complete!

### Next Steps:

1. **Read Documentation**: Check [README.md](README.md)
2. **Learn Concepts**: Review [CONCEPTS.md](CONCEPTS.md)
3. **Explore Code**: Study the models and controllers
4. **Customize**: Make it your own!

---

**Happy Development! 🚀**
