@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Top 10 Active Readers</h2>
                <a href="{{ route('reports.index') }}">
                    <i class="fas fa-arrow-left"></i> Back to Reports
                </a>
            </div>

            <h5>Most Active Readers</h5>
            <small class="text-muted">Ranked by number of books borrowed</small>
            @if($topReaders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">Rank</th>
                            <th>Reader</th>
                            <th>Email</th>
                            <th>Total Borrowings</th>
                            <th>Current Borrowings</th>
                            <th>Returned Books</th>
                            <th>Overdue Books</th>
                            <th>Member Since</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topReaders as $index => $reader)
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
                                        <strong>{{ $reader->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ ucfirst($reader->role) }}</small>
                                    </div>
                                </td>
                                <td>{{ $reader->email }}</td>
                                <td>
                                    <span class="text-primary fs-6">{{ $reader->total_borrowings }}</span>
                                </td>
                                <td>
                                    <span class="text-info">{{ $reader->current_borrowings }}</span>
                                </td>
                                <td>
                                    <span class="text-success">{{ $reader->returned_books }}</span>
                                </td>
                                <td>
                                    <span class="text-danger">{{ $reader->overdue_books }}</span>
                                </td>
                                <td>{{ $reader->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <div class="text-center py-5">
                    <h5 class="text-muted">No reader data available</h5>
                    <p class="text-muted">Reader statistics will appear here once books are borrowed.</p>
                </div>
            @endif

            @if($topReaders->count() > 0)
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6>Reader Statistics</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="stats-number">{{ $topReaders->sum('total_borrowings') }}</div>
                                        <div class="text-muted">Total Borrowings</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stats-number">{{ $topReaders->sum('returned_books') }}</div>
                                        <div class="text-muted">Returned Books</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stats-number">{{ $topReaders->sum('overdue_books') }}</div>
                                        <div class="text-muted">Overdue Books</div>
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
                                    This report shows the most active readers based:
                                </p>
                                <ul class="list-unstyled small">
                                    <li><i class="fas fa-check text-success mr-1"></i> Based on total borrowings</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> Includes current and returned books</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> Shows overdue book counts</li>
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
