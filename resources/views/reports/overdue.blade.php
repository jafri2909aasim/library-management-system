@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-0">
            <div class="p-3">
                <h6 class="text-white-50 text-uppercase mb-3">Reports</h6>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.index') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                            <i class="fas fa-chart-line"></i> Overview
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.top-books') ? 'active' : '' }}" href="{{ route('reports.top-books') }}">
                            <i class="fas fa-book"></i> Top Books
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.top-readers') ? 'active' : '' }}" href="{{ route('reports.top-readers') }}">
                            <i class="fas fa-users"></i> Top Readers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.borrowing-stats') ? 'active' : '' }}" href="{{ route('reports.borrowing-stats') }}">
                            <i class="fas fa-chart-bar"></i> Borrowing Stats
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.overdue') ? 'active' : '' }}" href="{{ route('reports.overdue') }}">
                            <i class="fas fa-exclamation-triangle"></i> Overdue Books
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-exclamation-triangle text-danger"></i> Overdue Books Report</h2>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Reports
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-exclamation-triangle text-danger"></i> Overdue Books Analysis</h5>
                    <small class="text-muted">Comprehensive report on overdue books and borrowers</small>
                </div>
                <div class="card-body">
                    @if($overdueBorrowings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Borrower</th>
                                        <th>Book</th>
                                        <th>Author</th>
                                        <th>Borrowed Date</th>
                                        <th>Due Date</th>
                                        <th>Days Overdue</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($overdueBorrowings as $borrowing)
                                        <tr class="{{ $borrowing->isOverdue() ? 'table-warning' : '' }}">
                                            <td>
                                                <div>
                                                    <strong>{{ $borrowing->user->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $borrowing->user->email }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $borrowing->book->title }}</strong>
                                                    <br>
                                                    <small class="text-muted">ISBN: {{ $borrowing->book->isbn }}</small>
                                                </div>
                                            </td>
                                            <td>{{ $borrowing->book->author }}</td>
                                            <td>{{ $borrowing->borrowed_date->format('M d, Y') }}</td>
                                            <td>
                                                <span class="text-danger">
                                                    {{ $borrowing->due_date->format('M d, Y') }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $daysOverdue = now()->diffInDays($borrowing->due_date, false);
                                                @endphp
                                                <span class="badge bg-danger">
                                                    {{ abs($daysOverdue) }} days
                                                </span>
                                            </td>
                                            <td>
                                                @if($borrowing->status === 'overdue')
                                                    <span class="badge bg-danger">Overdue</span>
                                                @elseif($borrowing->status === 'borrowed')
                                                    <span class="badge bg-warning">Borrowed</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($borrowing->status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-sm btn-outline-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-success" 
                                                                onclick="return confirm('Mark this book as returned?')">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">No Overdue Books!</h5>
                            <p class="text-muted">All books are returned on time. Great job!</p>
                        </div>
                    @endif
                </div>
            </div>

            @if($overdueBorrowings->count() > 0)
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-chart-pie"></i> Overdue Statistics</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="stats-number text-danger">{{ $overdueBorrowings->count() }}</div>
                                        <div class="text-muted">Total Overdue</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stats-number text-warning">{{ $overdueBorrowings->where('status', 'borrowed')->count() }}</div>
                                        <div class="text-muted">Borrowed</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stats-number text-danger">{{ $overdueBorrowings->where('status', 'overdue')->count() }}</div>
                                        <div class="text-muted">Marked Overdue</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-info-circle"></i> Report Information</h6>
                            </div>
                            <div class="card-body">
                                <p class="card-text small">
                                    This report shows all books that are past their due date. 
                                    Use this information to follow up with borrowers and manage overdue books.
                                </p>
                                <ul class="list-unstyled small">
                                    <li><i class="fas fa-check text-success mr-1"></i> Contact borrowers about overdue books</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> Update book status when returned</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> Monitor borrowing patterns</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
