@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Top 10 Most Read Books</h2>
                <a href="{{ route('reports.index') }}">
                    <i class="fas fa-arrow-left"></i> Back to Reports
                </a>
            </div>

            <h5> Most Popular Books</h5>
            <small class="text-muted">Ranked by number of borrowings</small>
            @if($topBooks->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="50">Rank</th>
                                <th>Book</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Total Borrowings</th>
                                <th>Available Copies</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topBooks as $index => $book)
                                <tr>
                                    <td>
                                        @if($index < 3)
                                            <span class="badge bg-warning fs-6">#{{ $index + 1 }}</span>
                                        @else
                                            <span class="badge bg-secondary fs-6">{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $book->title }}</strong>
                                            <br>
                                            <small class="text-muted">ISBN: {{ $book->isbn }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $book->author }}</td>
                                    <td>
                                        <span>{{ $book->category->name }}</span>
                                    </td>
                                    <td>
                                        <span class="fs-6">{{ $book->borrow_count }}</span>
                                    </td>
                                    <td>
                                        <span class="text-success">{{ $book->available_copies }}</span>
                                        <small class="text-muted">/ {{ $book->total_copies }}</small>
                                    </td>
                                    <td>
                                        @if($book->isAvailable())
                                            <span class="text-success">Available</span>
                                        @else
                                            <span class="text-warning">Not Available</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-info">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <h5 class="text-muted">No borrowing data available</h5>
                    <p class="text-muted">Borrowing statistics will appear here once books are borrowed.</p>
                </div>
            @endif

            @if($topBooks->count() > 0)
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6>Top Books Summary</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="stats-number">{{ $topBooks->sum('borrow_count') }}</div>
                                        <div class="text-muted">Total Borrowings</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stats-number">{{ $topBooks->where('available_copies', '>', 0)->count() }}</div>
                                        <div class="text-muted">Available Books</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stats-number">{{ $topBooks->count() }}</div>
                                        <div class="text-muted">Books Listed</div>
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
                                    This report shows the most popular books based:
                                </p>
                                <ul class="list-unstyled small">
                                    <li><i class="fas fa-check text-success mr-1"></i> Based on total borrowings</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> Updated in real-time</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> Includes availability status</li>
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
