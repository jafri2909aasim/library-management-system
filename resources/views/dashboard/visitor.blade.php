@extends('layouts.app')

@section('title', 'Visitor Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Welcome, {{ auth()->user()->name }}!</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('books.search') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-search"></i> Search Books
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Available Books</div>
                        <div class="stats-number">{{ $availableBooks }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Current Borrowings</div>
                        <div class="stats-number">{{ $currentBorrowings->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exchange-alt fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Borrowed</div>
                        <div class="stats-number">{{ $borrowingHistory->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-history fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1">Notifications</div>
                        <div class="stats-number">{{ $notifications->where('is_read', false)->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bell fa-2x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Current Borrowings -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Current Borrowings</h6>
            </div>
            <div class="card-body">
                @if($currentBorrowings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Due Date</th>
                                    <th>Days Left</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($currentBorrowings as $borrowing)
                                <tr>
                                    <td>{{ $borrowing->book->title }}</td>
                                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                                    <td>
                                        @php
                                            $daysLeft = now()->diffInDays($borrowing->due_date, false);
                                        @endphp
                                        @if($daysLeft > 0)
                                            <span class="badge bg-success">{{ $daysLeft }} days</span>
                                        @elseif($daysLeft == 0)
                                            <span class="badge bg-warning">Due today</span>
                                        @else
                                            <span class="badge bg-danger">{{ abs($daysLeft) }} days overdue</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($borrowing->status === 'borrowed')
                                            <span class="badge bg-primary">Borrowed</span>
                                        @else
                                            <span class="badge bg-danger">Overdue</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center">
                        <a href="{{ route('borrowings.index') }}" class="btn btn-primary">View All Borrowings</a>
                    </div>
                @else
                    <p class="text-muted text-center">You don't have any current borrowings.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Notifications -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Recent Notifications</h6>
            </div>
            <div class="card-body">
                @if($notifications->count() > 0)
                    @foreach($notifications as $notification)
                    <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }}">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">{{ $notification->title }}</h6>
                            <small>{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1">{{ $notification->message }}</p>
                    </div>
                    @endforeach
                    <div class="text-center mt-3">
                        <a href="{{ route('notifications.index') }}" class="btn btn-outline-primary btn-sm">View All Notifications</a>
                    </div>
                @else
                    <p class="text-muted text-center">No notifications.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recently Added Books -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Recently Added Books</h6>
            </div>
            <div class="card-body">
                @if($recentBooks->count() > 0)
                    <div class="row">
                        @foreach($recentBooks as $book)
                        <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
                            <div class="card h-100">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top book-cover" alt="{{ $book->title }}">
                                @else
                                    <div class="card-img-top book-cover d-flex align-items-center justify-content-center bg-light">
                                        <i class="fas fa-book fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <div class="card-body p-2">
                                    <h6 class="card-title text-truncate" title="{{ $book->title }}">{{ $book->title }}</h6>
                                    <p class="card-text text-muted small">{{ $book->author }}</p>
                                    <p class="card-text">
                                        <small class="text-muted">{{ $book->category->name }}</small>
                                    </p>
                                </div>
                                <div class="card-footer p-2">
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-primary w-100">View Details</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center">
                        <a href="{{ route('books.search') }}" class="btn btn-primary">Browse All Books</a>
                    </div>
                @else
                    <p class="text-muted text-center">No books available.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('books.search') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-search"></i><br>
                            Search Books
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('borrowings.create') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-plus"></i><br>
                            Borrow Book
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('borrowings.index') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-history"></i><br>
                            My Borrowings
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('notifications.index') }}" class="btn btn-outline-warning w-100">
                            <i class="fas fa-bell"></i><br>
                            Notifications
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
