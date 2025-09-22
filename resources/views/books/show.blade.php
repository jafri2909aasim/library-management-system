@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">{{ $book->title }}</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('books.index') }}">
            <i class="fas fa-arrow-left"></i> Back to Books
        </a>
        @if(auth()->user()->isAdmin())
            <div class="btn-group ms-2">
                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-warning">
                    Edit
                </a>
            </div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="img-fluid rounded mb-3" 
                         alt="{{ $book->title }}" style="max-height: 400px;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" 
                         style="height: 400px;">
                        <i class="fas fa-book fa-5x text-muted"></i>
                    </div>
                @endif
                
                <div class="d-grid gap-2">
                    @if($book->isAvailable())
                        @if(auth()->user()->isVisitor())
                            <a href="{{ route('borrowings.create', ['book_id' => $book->id]) }}" 
                               class="btn btn-success btn-lg">
                                <i class="fas fa-plus"></i> Borrow This Book
                            </a>
                        @endif
                    @else
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="fas fa-times"></i> Not Available
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <h5 class="mb-0">Book Details</h5>
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Title:</strong></div>
            <div class="col-sm-9">{{ $book->title }}</div>
        </div>
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Author:</strong></div>
            <div class="col-sm-9">{{ $book->author }}</div>
        </div>
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>ISBN:</strong></div>
            <div class="col-sm-9">{{ $book->isbn }}</div>
        </div>
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Category:</strong></div>
            <div class="col-sm-9">
                <span class="text-primary">{{ $book->category->name }}</span>
            </div>
        </div>
        
        @if($book->publisher)
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Publisher:</strong></div>
            <div class="col-sm-9">{{ $book->publisher }}</div>
        </div>
        @endif
        
        @if($book->publication_year)
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Publication Year:</strong></div>
            <div class="col-sm-9">{{ $book->publication_year }}</div>
        </div>
        @endif
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Availability:</strong></div>
            <div class="col-sm-9">
                <span class="text-{{ $book->isAvailable() ? 'success' : 'danger' }}">
                    {{ $book->available_copies }} / {{ $book->total_copies }} Available
                </span>
            </div>
        </div>
        
        @if($book->description)
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Description:</strong></div>
            <div class="col-sm-9">{{ $book->description }}</div>
        </div>
        @endif
        
        <div class="row mb-3">
            <div class="col-sm-3"><strong>Added:</strong></div>
            <div class="col-sm-9">{{ $book->created_at->format('M d, Y') }}</div>
        </div>
        
        @if(auth()->user()->isAdmin())
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Borrowing History</h5>
            </div>
            <div class="card-body">
                @if($book->borrowings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Borrowed Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($book->borrowings->take(10) as $borrowing)
                                <tr>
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
                @else
                    <p class="text-muted">No borrowing count for this book.</p>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
