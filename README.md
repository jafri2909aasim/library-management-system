# Library Management System

A comprehensive library management system built with Laravel, featuring user management, book catalog, borrowing system, and notifications.

## 🚀 Quick Start

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL/MariaDB or SQLite
- Node.js and NPM (for frontend assets)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd library-management-system
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Set up the database**
   ```bash
   # Option 1: Use the automated setup script (recommended)
   ./setup_database.sh
   
   # Option 2: Manual setup (see DATABASE_SETUP.md for details)
   ```

4. **Start the application**
   ```bash
   php artisan serve
   ```

### Default Login Credentials

- **Admin**: `admin@library.com` / `password`
- **Visitor**: `priya.sharma@library.com` / `password`

## 📊 Database Setup

The project includes pre-populated database files with realistic sample data:

- **SQL Dump**: `database/library_dump.sql` (MySQL/MariaDB)
- **SQLite Database**: `database/library.sqlite3`
- **Setup Script**: `setup_database.sh` (automated setup)

For detailed database setup instructions, see [DATABASE_SETUP.md](DATABASE_SETUP.md).

## 🎯 Features

- **User Management**: Admin and visitor roles with different permissions
- **Book Catalog**: Comprehensive book management with categories and inventory tracking
- **Borrowing System**: Book checkout, return, and overdue management
- **Notifications**: Automated alerts for due dates and overdue books
- **Reports**: Borrowing statistics, popular books, and overdue reports
- **Search**: Advanced book search and filtering

## 📚 Documentation

- **[Main Functionalities](MAIN_FUNCTIONALITIES.md)** - Core features overview
- **[Complete System Documentation](SYSTEM_DOCUMENTATION.md)** - Comprehensive technical documentation
- **[Database Setup](DATABASE_SETUP.md)** - Database configuration guide

## 📁 Sample Data Included

The database comes pre-loaded with:
- 14 users (1 admin, 13 visitors) with diverse Indian names
- 15 book categories
- 25 books with realistic details
- 15 borrowing records (active, returned, overdue)
- 11 notifications for testing

## 🛠️ Development

### Running Tests
```bash
php artisan test
```

### Building Assets
```bash
npm run dev
# or
npm run build
```

### Database Migrations
```bash
php artisan migrate
php artisan db:seed
```

## 📖 Documentation

- [Database Setup Guide](DATABASE_SETUP.md)
- [Laravel Documentation](https://laravel.com/docs)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
