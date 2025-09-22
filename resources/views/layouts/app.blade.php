<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Library Management System')</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }
        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            transition: box-shadow 0.15s ease-in-out;
        }
        .btn {
            border-radius: 0.375rem;
        }
        .table th {
            border-top: none;
            font-weight: 600;
        }
        .badge {
            font-size: 0.75em;
        }
        .alert {
            border: none;
            border-radius: 0.5rem;
        }
        .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        /* Pagination styling */
        .pagination {
            margin-bottom: 0;
        }
        
        .pagination .page-link {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.25;
        }
        
        .pagination .page-item .page-link i {
            font-size: 0.75rem !important;
            vertical-align: middle;
        }
        
        .pagination-sm .page-link {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .pagination-sm .page-item .page-link i {
            font-size: 0.625rem !important;
        }
        .sidebar {
            min-height: 100vh;
            background-color: rgba(33, 37, 41, 1)
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 0.75rem 1rem;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #797f86;
        }
        .main-content {
            padding: 2rem;
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        .stats-card .card-body {
            padding: 1.5rem;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
        }
        .book-cover {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 0.375rem;
        }
        .notification-item {
            border-left: 4px solid #007bff;
            padding: 1rem;
            margin-bottom: 0.5rem;
            background-color: #f8f9fa;
        }
        .notification-item.unread {
            background-color: #e3f2fd;
            border-left-color: #2196f3;
        }
        .search-form {
            background-color: white;
            margin-bottom: 2rem;
        }
        .pagination {
            justify-content: center;
        }
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }
            .stats-number {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    Library Management System
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    @if(auth()->check())
                    <ul class="navbar-nav me-auto">
                        @if(auth()->user()->isVisitor())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">
                                <i class="fas fa-book"></i> Books
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">
                                <i class="fas fa-exchange-alt"></i> Borrowings
                            </a>
                        </li>
                        @endif
                    </ul>
                    @else
                    <ul class="navbar-nav me-auto"></ul>
                    @endif
                    
                    <ul class="navbar-nav">
                        @if(auth()->check())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                <span class="badge bg-danger" id="notification-count">0</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" id="notification-dropdown">
                                <li><h6 class="dropdown-header">Notifications</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('notifications.index') }}">View All Notifications</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> {{ auth()->user()->name }}
                                <span class="badge bg-{{ auth()->user()->isAdmin() ? 'primary' : 'success' }}">
                                    {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </li>
                        @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                               Register
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                @if(auth()->check() && auth()->user()->isAdmin())
                <div class="col-md-2 sidebar p-0">
                    <div class="p-3">
                        <h6 class="text-white-50 text-uppercase mb-3">Menus</h6>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">
                                    Books
                                </a>
                            </li>
                            <!-- <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('books.search') ? 'active' : '' }}" href="{{ route('books.search') }}">
                                    Search Books
                                </a>
                            </li> -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                                    Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">
                                    Borrowings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                    Reports
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-10 main-content">
                @else
                <div class="col-12 main-content">
                @endif
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Ensure pagination links work correctly
        document.addEventListener('DOMContentLoaded', function() {
            // Fix pagination links if they're not working
            document.querySelectorAll('.pagination a').forEach(link => {
                if (link.getAttribute('href') === '#') {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        console.log('Pagination link clicked but href is #');
                    });
                }
            });
        });
    </script>
    
    <script>
        // Load notification count
        function loadNotificationCount() {
            @if(auth()->check())
            fetch('{{ route("notifications.unread-count") }}')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    const countElement = document.getElementById('notification-count');
                    if (countElement) {
                        countElement.textContent = data.count;
                        if (data.count > 0) {
                            countElement.classList.remove('d-none');
                        } else {
                            countElement.classList.add('d-none');
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading notification count:', error);
                    // Don't redirect on error, just log it
                });
            @endif
        }

        // Load recent notifications
        function loadRecentNotifications() {
            @if(auth()->check())
            fetch('{{ route("notifications.recent") }}')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    const dropdown = document.getElementById('notification-dropdown');
                    if (dropdown) {
                        const header = dropdown.querySelector('.dropdown-header');
                        const divider = dropdown.querySelector('.dropdown-divider');
                        const viewAll = dropdown.querySelector('a[href="{{ route("notifications.index") }}"]');
                        
                        // Clear existing notifications
                        const existingNotifications = dropdown.querySelectorAll('.notification-item');
                        existingNotifications.forEach(item => item.remove());
                        
                        if (data.length > 0) {
                            data.forEach(notification => {
                                const notificationItem = document.createElement('li');
                                notificationItem.className = 'notification-item';
                                notificationItem.innerHTML = `
                                    <a class="dropdown-item" href="{{ route('notifications.index') }}">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h6 class="mb-1">${notification.title}</h6>
                                            <small>${new Date(notification.created_at).toLocaleDateString()}</small>
                                        </div>
                                        <p class="mb-1">${notification.message}</p>
                                    </a>
                                `;
                                dropdown.insertBefore(notificationItem, divider);
                            });
                        } else {
                            const noNotifications = document.createElement('li');
                            noNotifications.innerHTML = '<a class="dropdown-item text-muted">No notifications</a>';
                            dropdown.insertBefore(noNotifications, divider);
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading recent notifications:', error);
                    // Don't redirect on error, just log it
                });
            @endif
        }

        // Load notifications on page load (only for authenticated users)
        document.addEventListener('DOMContentLoaded', function() {
            @if(auth()->check())
            loadNotificationCount();
            loadRecentNotifications();
            
            // Refresh notifications every 30 seconds
            setInterval(function() {
                loadNotificationCount();
                loadRecentNotifications();
            }, 30000);
            @endif
        });
    </script>
</body>
</html>
