@extends('layouts.app')

@section('title', 'Books Management')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Books Management</h1>
    @if(auth()->user()->isAdmin())
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('books.create') }}" class="btn btn-primary">
                Add New Book
            </a>
        </div>
    </div>
    @endif
</div>

<!-- Search Form -->
<div class="search-form">
    <form method="GET" action="{{ route('books.index') }}">
        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="search" class="form-label">Search Books</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="title or author">
            </div>
            <div class="col-md-3 mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <a href="{{ route('books.index') }}">
                        Clear
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Search Results Info -->
@if(request('search') || request('category'))
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    @if(request('search'))
        Search results for "<strong>{{ request('search') }}</strong>"
    @endif
    @if(request('search') && request('category'))
        in
    @endif
    @if(request('category'))
        <strong>{{ $categories->where('id', request('category'))->first()->name ?? 'Unknown Category' }}</strong>
    @endif
    - Found {{ $books->total() }} book(s)
</div>
@endif

<!-- Books Grid -->
<div class="row">
    @forelse($books as $book)
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card h-100">
            @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top book-cover" alt="{{ $book->title }}">
            @else
                <div class="card-img-top book-cover d-flex align-items-center justify-content-center bg-light">
                    <i class="fas fa-book fa-3x text-muted"></i>
                </div>
            @endif
            <div class="card-body">
                <h5 class="card-title text-truncate" title="{{ $book->title }}">{{ $book->title }}</h5>
                <p class="card-text text-muted">{{ $book->author }}</p>
                <p class="card-text">
                    <small class="text-muted">{{ $book->category->name }}</small>
                </p>
                <p class="card-text">
                    <span class="text-{{ $book->isAvailable() ? 'success' : 'danger' }}">
                        {{ $book->available_copies }} / {{ $book->total_copies }} Available
                    </span>
                </p>
                @if($book->description)
                    <p class="card-text small text-muted">{{ Str::limit($book->description, 100) }}</p>
                @endif
            </div>
            <div class="card-footer">
                <div class="d-grid gap-2">
                    <a href="{{ route('books.show', $book) }}" class="btn btn-outline-primary btn-sm">
                        View Details
                    </a>
                    @if(auth()->user()->isAdmin())
                        <div class="btn-group" role="group">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-warning btn-sm">
                                Edit
                            </a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" 
                                        onclick="return confirm('Are you sure you want to delete this book?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    @elseif($book->isAvailable())
                        <a href="{{ route('borrowings.create', ['book_id' => $book->id]) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Borrow Book
                        </a>
                    @else
                        <button class="btn btn-secondary btn-sm" disabled>
                            <i class="fas fa-times"></i> Not Available
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="fas fa-book fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">No books found</h4>
            <p class="text-muted">Try adjusting your search criteria or add some books to get started.</p>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('books.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add First Book
                </a>
            @endif
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($books->hasPages())
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Books pagination">
            {{ $books->appends(request()->query())->links('vendor.pagination.simple') }}
        </nav>
    </div>
@endif
@endsection
