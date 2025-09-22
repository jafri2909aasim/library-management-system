@extends('layouts.app')

@section('title', 'Borrowings')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Borrowings</h1>
    @if(auth()->user()->isVisitor())
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('borrowings.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Borrow New Book
            </a>
        </div>
    </div>
    @endif
</div>

@if(auth()->user()->isAdmin())
<!-- Filter Options -->
<div class="row mb-3">
    <div class="col-md-3">
        <div class="btn-group" role="group">
            <a href="{{ route('borrowings.index') }}" 
               class="btn btn-outline-primary {{ !request('status') ? 'active' : '' }}">
                All
            </a>
            <a href="{{ route('borrowings.index', ['status' => 'borrowed']) }}" 
               class="btn btn-outline-primary {{ request('status') == 'borrowed' ? 'active' : '' }}">
                Borrowed
            </a>
            <a href="{{ route('borrowings.index', ['status' => 'returned']) }}" 
               class="btn btn-outline-primary {{ request('status') == 'returned' ? 'active' : '' }}">
                Returned
            </a>
            <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}" 
               class="btn btn-outline-primary {{ request('status') == 'overdue' ? 'active' : '' }}">
                Overdue
            </a>
        </div>
    </div>
</div>
@endif



@if($borrowings->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Author</th>
                    @if(auth()->user()->isAdmin())
                    <th>Borrower</th>
                    @endif
                    <th>Borrowed Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $borrowing)
                <tr>
                    <td>
                        {{ $borrowing->book->title }}
                    </td>
                    <td>{{ $borrowing->book->author }}</td>
                    @if(auth()->user()->isAdmin())
                    <td>{{ $borrowing->user->name }}</td>
                    @endif
                    <td>{{ $borrowing->borrowed_date->format('M d, Y') }}</td>
                    <td>
                        {{ $borrowing->due_date->format('M d, Y') }}
                        @if($borrowing->isOverdue())
                            <br><small class="text-danger">Overdue</small>
                        @endif
                    </td>
                    <td>
                        @if($borrowing->status === 'borrowed')
                            <span class="text-primary">Borrowed</span>
                        @elseif($borrowing->status === 'returned')
                            <span class="text-success">Returned</span>
                        @else
                            <span class="text-danger">Overdue</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-outline-info btn-sm">
                                View
                            </a>
                            @if($borrowing->status === 'borrowed')
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success btn-sm" 
                                                onclick="return confirm('Mark this book as returned?')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('borrowings.mark-overdue', $borrowing) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-warning btn-sm" 
                                                onclick="return confirm('Mark this book as overdue?')">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-outline-secondary btn-sm" disabled>
                                        <i class="fas fa-clock"></i> Active
                                    </button>
                                @endif
                            @elseif($borrowing->status === 'returned')
                                <span class="text-muted small">Returned on {{ $borrowing->returned_date->format('M d, Y') }}</span>
                            @else
                                <span class="text-danger small">Overdue</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $borrowings->appends(request()->query())->links('vendor.pagination.simple') }}
    </div>
@else
    <div class="text-center py-5">
        <h4 class="text-muted">No data found</h4>
        <p class="text-muted">
            @if(auth()->user()->isAdmin())
                
            @else
                You haven't borrowed any books yet.
            @endif
        </p>
        @if(auth()->user()->isVisitor())
            <a href="{{ route('books.search') }}" class="btn btn-primary">
                <i class="fas fa-search"></i> Browse Books
            </a>
        @endif
    </div>
@endif

@endsection
