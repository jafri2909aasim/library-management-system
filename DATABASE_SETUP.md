# Database Setup Instructions

This document provides instructions for setting up the Library Management System database with realistic sample data.

## Available Database Files

The project includes pre-populated database files with realistic sample data:

1. **`database/library_dump.sql`** - MySQL/MariaDB SQL dump file
2. **`database/library.sqlite3`** - SQLite database file

## Sample Data Included

The database comes pre-loaded with:

### Users (12 users)
- **Admin User**: `admin@library.com` / `password` (admin role)
- **11 Visitor Users**: Diverse Indian names representing different communities with various borrowing patterns

### Categories (15 categories)
- Fiction, Non-Fiction, Science Fiction, Mystery, Romance
- Biography, History, Science, Technology, Art
- Philosophy, Psychology, Business, Health, Travel

### Books (25 books)
- Classic literature (The Great Gatsby, To Kill a Mockingbird, 1984)
- Modern bestsellers (The Da Vinci Code, Gone Girl, Becoming)
- Technical books (Clean Code, The Design of Everyday Things)
- Self-help and business books (Atomic Habits, The Lean Startup)
- Science and philosophy books (A Brief History of Time, Sapiens)

### Borrowings (15 borrowing records)
- **Active borrowings**: Books currently checked out
- **Returned books**: Completed borrowing transactions
- **Overdue books**: Books past their due date (for testing overdue functionality)

### Notifications (11 notifications)
- Overdue book alerts
- Due date reminders
- Various notification types for testing

## Setup Options

### Option 1: Using SQL Dump (MySQL/MariaDB)

1. **Create a MySQL database:**
   ```bash
   mysql -u root -p
   CREATE DATABASE library_management;
   EXIT;
   ```

2. **Import the SQL dump:**
   ```bash
   mysql -u root -p library_management < database/library_dump.sql
   ```

3. **Update your `.env` file:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=library_management
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

### Option 2: Using SQLite Database

1. **Copy the SQLite database:**
   ```bash
   cp database/library.sqlite3 database/database.sqlite
   ```

2. **Update your `.env` file:**
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=/absolute/path/to/database/database.sqlite
   ```

### Option 3: Using Laravel Migrations and Seeders

1. **Run migrations:**
   ```bash
   php artisan migrate
   ```

2. **Run seeders:**
   ```bash
   php artisan db:seed
   ```

## Default Login Credentials

After importing the database, you can log in with:

- **Admin Account:**
  - Email: `admin@library.com`
  - Password: `password`

- **Visitor Accounts:**
  - Email: `priya.sharma@library.com` (or any other visitor email)
  - Password: `password`

## Database Schema

The database includes the following tables:

- **users** - User accounts (admin and visitors)
- **categories** - Book categories
- **books** - Book catalog with inventory tracking
- **borrowings** - Book borrowing transactions
- **notifications** - System notifications
- **migrations** - Laravel migration tracking
- **password_reset_tokens** - Password reset functionality
- **password_resets** - Legacy password reset table
- **failed_jobs** - Queue job failures
- **personal_access_tokens** - API authentication

## Features Demonstrated

The sample data demonstrates:

1. **User Management**: Different user roles and permissions
2. **Book Catalog**: Diverse book collection with proper categorization
3. **Borrowing System**: Active, returned, and overdue books
4. **Inventory Tracking**: Available vs. total copies
5. **Notification System**: Various notification types
6. **Real-world Scenarios**: Overdue books, due date reminders

## Troubleshooting

### Common Issues

1. **Permission Errors**: Ensure the database files have proper read/write permissions
2. **Connection Issues**: Verify database credentials in `.env` file
3. **Migration Errors**: If using migrations, ensure all dependencies are installed

### Verification

To verify the database is working correctly:

1. **Check user count:**
   ```bash
   php artisan tinker
   >>> App\Models\User::count()
   ```

2. **Check book count:**
   ```bash
   >>> App\Models\Book::count()
   ```

3. **Check borrowing count:**
   ```bash
   >>> App\Models\Borrowing::count()
   ```

## File Locations

- SQL Dump: `database/library_dump.sql`
- SQLite Database: `database/library.sqlite3`
- Migrations: `database/migrations/`
- Seeders: `database/seeders/`

## Support

If you encounter any issues with the database setup, please check:

1. Laravel documentation for database configuration
2. Your database server logs
3. The application logs in `storage/logs/`

The database is designed to work out-of-the-box with the Library Management System, providing a realistic demonstration of all features with meaningful sample data.
