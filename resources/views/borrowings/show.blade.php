@extends('layouts.app')

@section('title', 'Borrowing Details')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Borrowing Details</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('borrowings.index') }}">
            <i class="fas fa-arrow-left"></i> Back to Borrowings
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <h5 class="mb-0">Borrowing Information</h5>
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Book:</strong></div>
            <div class="col-sm-9">
                {{ $borrowing->book->title }}
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Author:</strong></div>
            <div class="col-sm-9">{{ $borrowing->book->author }}</div>
        </div>
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>ISBN:</strong></div>
            <div class="col-sm-9">{{ $borrowing->book->isbn }}</div>
        </div>
        
        @if(auth()->user()->isAdmin())
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Borrower:</strong></div>
            <div class="col-sm-9">{{ $borrowing->user->name }}</div>
        </div>
        @endif
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Borrowed Date:</strong></div>
            <div class="col-sm-9">{{ $borrowing->borrowed_date->format('M d, Y') }}</div>
        </div>
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Due Date:</strong></div>
            <div class="col-sm-9">
                {{ $borrowing->due_date->format('M d, Y') }}
                @if($borrowing->isOverdue())
                    <span class="texttext-2">Overdue</span>
                @endif
            </div>
        </div>
        
        @if($borrowing->returned_date)
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Returned Date:</strong></div>
            <div class="col-sm-9">{{ $borrowing->returned_date->format('M d, Y') }}</div>
        </div>
        @endif
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Status:</strong></div>
            <div class="col-sm-9">
                @if($borrowing->status === 'borrowed')
                    <span class="text-primary">Borrowed</span>
                @elseif($borrowing->status === 'returned')
                    <span class="text-success">Returned</span>
                @else
                    <span class="text-danger">Overdue</span>
                @endif
            </div>
        </div>
        
        @if($borrowing->notes)
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Notes:</strong></div>
            <div class="col-sm-9">{{ $borrowing->notes }}</div>
        </div>
        @endif
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                @if($borrowing->status === 'borrowed')
                    @if(auth()->user()->isAdmin())
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" 
                                    onclick="return confirm('Mark this book as returned?')">
                                <i class="fas fa-check"></i> Mark as Returned
                            </button>
                        </form>
                        
                        <form action="{{ route('borrowings.mark-overdue', $borrowing) }}" method="POST" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100" 
                                    onclick="return confirm('Mark this book as overdue?')">
                                <i class="fas fa-exclamation-triangle"></i> Mark as Overdue
                            </button>
                        </form>
                    @else
                        <p class="text-muted">This book is currently borrowed. Contact the library for return instructions.</p>
                    @endif
                @elseif($borrowing->status === 'returned')
                    <p class="text-success">
                        <i class="fas fa-check-circle"></i> This book has been returned.
                    </p>
                @else
                    <p class="text-danger">
                        <i class="fas fa-exclamation-triangle"></i> This book is overdue.
                    </p>
                @endif
                
                <a href="{{ route('books.show', $borrowing->book) }}" class="btn btn-outline-primary w-100">
                    <i class="fas fa-book"></i> View Book Details
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
