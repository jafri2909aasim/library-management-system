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
                <h2><i class="fas fa-chart-bar text-info"></i> Monthly Borrowing Statistics</h2>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Reports
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-line"></i> Borrowing Trends (Last 12 Months)</h5>
                    <small class="text-muted">Monthly breakdown of borrowing activities</small>
                </div>
                <div class="card-body">
                    @if($monthlyStats->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Year</th>
                                        <th>Total Borrowings</th>
                                        <th>Returned Books</th>
                                        <th>Overdue Books</th>
                                        <th>Return Rate</th>
                                        <th>Overdue Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($monthlyStats as $stat)
                                        <tr>
                                            <td>
                                                <strong>{{ date('F', mktime(0, 0, 0, $stat->month, 1)) }}</strong>
                                            </td>
                                            <td>{{ $stat->year }}</td>
                                            <td>
                                                <span class="badge bg-primary fs-6">{{ $stat->total_borrowings }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">{{ $stat->returned_books }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-danger">{{ $stat->overdue_books }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $returnRate = $stat->total_borrowings > 0 ? round(($stat->returned_books / $stat->total_borrowings) * 100, 1) : 0;
                                                @endphp
                                                <span class="badge bg-{{ $returnRate >= 80 ? 'success' : ($returnRate >= 60 ? 'warning' : 'danger') }}">
                                                    {{ $returnRate }}%
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $overdueRate = $stat->total_borrowings > 0 ? round(($stat->overdue_books / $stat->total_borrowings) * 100, 1) : 0;
                                                @endphp
                                                <span class="badge bg-{{ $overdueRate <= 10 ? 'success' : ($overdueRate <= 20 ? 'warning' : 'danger') }}">
                                                    {{ $overdueRate }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No borrowing data available</h5>
                            <p class="text-muted">Monthly statistics will appear here once books are borrowed.</p>
                        </div>
                    @endif
                </div>
            </div>

            @if($monthlyStats->count() > 0)
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6><i class="fas fa-chart-pie"></i> Overall Statistics</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="stats-number text-primary">{{ $monthlyStats->sum('total_borrowings') }}</div>
                                        <div class="text-muted">Total Borrowings</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stats-number text-success">{{ $monthlyStats->sum('returned_books') }}</div>
                                        <div class="text-muted">Returned Books</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="stats-number text-danger">{{ $monthlyStats->sum('overdue_books') }}</div>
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
                                    This report shows monthly borrowing trends over the last 12 months. 
                                    It helps identify patterns and peak borrowing periods.
                                </p>
                                <ul class="list-unstyled small">
                                    <li><i class="fas fa-check text-success mr-1"></i> Monthly borrowing counts</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> Return and overdue rates</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> Trend analysis</li>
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
