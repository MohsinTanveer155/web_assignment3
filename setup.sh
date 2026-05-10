#!/bin/bash

# To-Do App Setup Script for Linux/Mac

echo "🚀 To-Do App - Setup Script"
echo "============================"

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.1 or higher."
    exit 1
fi

echo "✅ PHP found: $(php -v | head -n 1)"

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer."
    exit 1
fi

echo "✅ Composer found"

# Install dependencies
echo ""
echo "📦 Installing dependencies..."
composer install

# Copy environment file
echo ""
echo "📄 Setting up environment..."
cp .env.example .env
echo "✅ .env file created"

# Generate application key
echo ""
echo "🔑 Generating application key..."
php artisan key:generate

# Create SQLite database
echo ""
echo "🗄️  Setting up database..."
touch database/database.sqlite

# Update .env for SQLite
sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/g' .env

# Run migrations
echo ""
echo "🔄 Running migrations..."
php artisan migrate

# Seed database
read -p "Do you want to seed sample data? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan db:seed
    echo "✅ Sample data seeded"
fi

# Set permissions
echo ""
echo "🔐 Setting permissions..."
chmod -R 755 storage bootstrap/cache

echo ""
echo "=============================="
echo "✅ Setup Complete!"
echo "=============================="
echo ""
echo "🎉 To start the application, run:"
echo "   php artisan serve"
echo ""
echo "📍 Then visit: http://localhost:8000"
echo ""
