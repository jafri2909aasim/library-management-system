@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="h2">Admin Dashboard</h1>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold mb-1">Total Books</div>
                        {{ $totalBooks }}
                    </div>
                </div>
            </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold mb-1">Total Users</div>
                        {{ $totalUsers }}
                    </div>
                </div>
            </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold mb-1">Active Borrowings</div>
                        {{ $activeBorrowings }}
                    </div>
                </div>
            </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold mb-1">Overdue Books</div>
                        {{ $overdueBorrowings }}
                    </div>
                </div>
            </div>
    </div>
</div>

<div class="row">
    <!-- recent book borrowings/not -->
    <div class="col-lg-12 mb-4">
        <h6 class="m-0 font-weight-bold text-primary">Recent Borrowings</h6>
        <div class="card-body">
            @if($recentBorrowings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>User</th>
                                <th>Borrowed Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBorrowings as $borrowing)
                            <tr>
                                <td>{{ $borrowing->book->title }}</td>
                                <td>{{ $borrowing->user->name }}</td>
                                <td>{{ $borrowing->borrowed_date->format('M d, Y') }}</td>
                                <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                                <td>
                                    @if($borrowing->status === 'borrowed')
                                        <span class="text-primary">Borrowed</span>
                                    @elseif($borrowing->status === 'returned')
                                        <span class="text-success">Returned</span>
                                    @else
                                        <span class="text-danger">Overdue</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center">
                    <a href="{{ route('borrowings.index') }}" >View All Borrowings</a>
                </div>
            @else
                <p class="text-muted text-center">No recent borrowings count.</p>
            @endif
        </div>
    </div>
</div>
@endsection
