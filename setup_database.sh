#!/bin/bash

# Library Management System Database Setup Script
# This script helps you set up the database with sample data

echo "📚 Library Management System - Database Setup"
echo "=============================================="
echo ""

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: Please run this script from the Laravel project root directory"
    exit 1
fi

echo "🔍 Checking for existing database files..."
echo ""

# Check for SQLite database
if [ -f "database/library.sqlite3" ]; then
    echo "✅ Found SQLite database: database/library.sqlite3"
    SQLITE_AVAILABLE=true
else
    echo "❌ SQLite database not found"
    SQLITE_AVAILABLE=false
fi

# Check for SQL dump
if [ -f "database/library_dump.sql" ]; then
    echo "✅ Found SQL dump: database/library_dump.sql"
    SQL_AVAILABLE=true
else
    echo "❌ SQL dump not found"
    SQL_AVAILABLE=false
fi

echo ""

# Menu for database setup
echo "Choose your database setup option:"
echo "1) Use SQLite database (recommended for quick setup)"
echo "2) Use SQL dump with MySQL/MariaDB"
echo "3) Use Laravel migrations and seeders"
echo "4) Exit"
echo ""

read -p "Enter your choice (1-4): " choice

case $choice in
    1)
        if [ "$SQLITE_AVAILABLE" = true ]; then
            echo ""
            echo "🔧 Setting up SQLite database..."
            
            # Copy SQLite database
            cp database/library.sqlite3 database/database.sqlite
            
            # Update .env file for SQLite
            if [ -f ".env" ]; then
                echo "📝 Updating .env file for SQLite..."
                sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env
                sed -i 's/DB_DATABASE=.*/DB_DATABASE=database\/database.sqlite/' .env
            else
                echo "⚠️  .env file not found. Please create one from .env.example"
            fi
            
            echo "✅ SQLite database setup complete!"
            echo "📁 Database file: database/database.sqlite"
        else
            echo "❌ SQLite database file not found. Please ensure database/library.sqlite3 exists."
        fi
        ;;
    2)
        if [ "$SQL_AVAILABLE" = true ]; then
            echo ""
            echo "🔧 Setting up MySQL/MariaDB database..."
            
            # Get database credentials
            read -p "Enter MySQL username (default: root): " db_user
            db_user=${db_user:-root}
            
            read -s -p "Enter MySQL password: " db_pass
            echo ""
            
            read -p "Enter database name (default: library_management): " db_name
            db_name=${db_name:-library_management}
            
            # Create database
            echo "📊 Creating database..."
            mysql -u "$db_user" -p"$db_pass" -e "CREATE DATABASE IF NOT EXISTS $db_name;"
            
            # Import SQL dump
            echo "📥 Importing data..."
            mysql -u "$db_user" -p"$db_pass" "$db_name" < database/library_dump.sql
            
            # Update .env file
            if [ -f ".env" ]; then
                echo "📝 Updating .env file for MySQL..."
                sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=mysql/' .env
                sed -i 's/DB_HOST=.*/DB_HOST=127.0.0.1/' .env
                sed -i 's/DB_PORT=.*/DB_PORT=3306/' .env
                sed -i "s/DB_DATABASE=.*/DB_DATABASE=$db_name/" .env
                sed -i "s/DB_USERNAME=.*/DB_USERNAME=$db_user/" .env
                sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$db_pass/" .env
            else
                echo "⚠️  .env file not found. Please create one from .env.example"
            fi
            
            echo "✅ MySQL database setup complete!"
        else
            echo "❌ SQL dump file not found. Please ensure database/library_dump.sql exists."
        fi
        ;;
    3)
        echo ""
        echo "🔧 Setting up database using Laravel migrations and seeders..."
        
        # Check if .env exists
        if [ ! -f ".env" ]; then
            echo "📝 Creating .env file from .env.example..."
            cp .env.example .env
            echo "⚠️  Please update your database credentials in .env file before continuing."
            read -p "Press Enter when you've updated the .env file..."
        fi
        
        # Generate application key
        echo "🔑 Generating application key..."
        php artisan key:generate
        
        # Run migrations
        echo "📊 Running migrations..."
        php artisan migrate
        
        # Run seeders
        echo "🌱 Running seeders..."
        php artisan db:seed
        
        echo "✅ Database setup complete using migrations and seeders!"
        ;;
    4)
        echo "👋 Goodbye!"
        exit 0
        ;;
    *)
        echo "❌ Invalid choice. Please run the script again."
        exit 1
        ;;
esac

echo ""
echo "🎉 Database setup complete!"
echo ""
echo "📋 Default login credentials:"
echo "   Admin: admin@library.com / password"
echo "   Visitor: john@example.com / password"
echo ""
echo "🚀 You can now start the application with:"
echo "   php artisan serve"
echo ""
echo "📖 For more information, see DATABASE_SETUP.md"
