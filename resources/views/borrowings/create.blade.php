@extends('layouts.app')

@section('title', 'Borrow Book')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Borrow Book</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('borrowings.index') }}">
            <i class="fas fa-arrow-left"></i> Back to Borrowings
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h5 class="mb-0">Borrowing Information</h5>
        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="book_id" class="form-label">Select Book <span class="text-danger">*</span></label>
                <select class="form-select @error('book_id') is-invalid @enderror" 
                        id="book_id" name="book_id" required>
                    <option value="">Choose a book to borrow</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" 
                                {{ old('book_id') == $book->id ? 'selected' : '' }}
                                {{ request('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }} by {{ $book->author }} 
                            ({{ $book->available_copies }} available)
                        </option>
                    @endforeach
                </select>
                @error('book_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                        id="due_date" name="due_date" 
                        value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}" 
                        min="{{ now()->addDay()->format('Y-m-d') }}" required>
                @error('due_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="notes" class="form-label">Notes (Optional)</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" 
                            id="notes" name="notes" rows="3" 
                            placeholder="Any special notes or requests...">{{ old('notes') }}</textarea>
                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Book Information Display -->
            <div id="book-info" class="card mt-3" style="display: none;">
                <div class="card-header">
                    <h6 class="mb-0">Book Details</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Title:</strong> <span id="book-title"></span></p>
                            <p><strong>Author:</strong> <span id="book-author"></span></p>
                            <p><strong>ISBN:</strong> <span id="book-isbn"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Category:</strong> <span id="book-category"></span></p>
                            <p><strong>Available Copies:</strong> <span id="book-available"></span></p>
                            <p><strong>Total Copies:</strong> <span id="book-total"></span></p>
                        </div>
                    </div>
                    <div id="book-description" class="mt-2">
                        <p><strong>Description:</strong></p>
                        <p id="book-desc-text" class="text-muted"></p>
                    </div>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary me-md-2">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    Borrow Book
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bookSelect = document.getElementById('book_id');
    const bookInfo = document.getElementById('book-info');
    const books = @json($books);
    
    bookSelect.addEventListener('change', function() {
        const selectedBookId = this.value;
        
        if (selectedBookId) {
            const book = books.find(b => b.id == selectedBookId);
            if (book) {
                document.getElementById('book-title').textContent = book.title;
                document.getElementById('book-author').textContent = book.author;
                document.getElementById('book-isbn').textContent = book.isbn;
                document.getElementById('book-category').textContent = book.category.name;
                document.getElementById('book-available').textContent = book.available_copies;
                document.getElementById('book-total').textContent = book.total_copies;
                document.getElementById('book-desc-text').textContent = book.description || 'No description available';
                
                bookInfo.style.display = 'block';
            }
        } else {
            bookInfo.style.display = 'none';
        }
    });
    
    // If a book is pre-selected (from URL parameter), trigger the change event
    if (bookSelect.value) {
        bookSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection
