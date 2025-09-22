@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Reports Dashboard</h2>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="stats-number">{{ $totalBooks ?? 0 }}</div>
                        <div>Total Books</div>
                    </div>
                </div>
                <div class="col-md-3">
                        <div class="text-center">
                            <div class="stats-number">{{ $totalUsers ?? 0 }}</div>
                            <div>Total Users</div>
                        </div>
                </div>
                <div class="col-md-3">
                        <div class="text-center">
                            <div class="stats-number">{{ $totalBorrowings ?? 0 }}</div>
                            <div>Total Borrowings</div>
                        </div>
                    </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Quick Reports</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <a href="{{ route('reports.top-books') }}" class="list-group-item list-group-item-action">
                                    <i class="fas fa-book mr-2"></i> Top 10 Most Read Books
                                </a>
                                <a href="{{ route('reports.top-readers') }}" class="list-group-item list-group-item-action">
                                    <i class="fas fa-users mr-2"></i> Top 10 Active Readers
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-info-circle"></i> Report Information</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Use the reports section to analyze library usage patterns, identify popular books, and track borrowing trends.</p>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success mr-2"></i> View most popular books</li>
                                <li><i class="fas fa-check text-success mr-2"></i> Track active readers</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
