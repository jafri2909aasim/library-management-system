@extends('layouts.app')

@section('title', 'Debug Pagination')

@section('content')
<div class="container">
    <h1>Pagination Debug</h1>
    
    <div class="row">
        <div class="col-12">
            <h3>Test Pagination</h3>
            <p>This page tests if pagination is working correctly.</p>
            
            <!-- Test pagination with sample data -->
            <div class="d-flex justify-content-center">
                <nav aria-label="Page navigation example">
                    <ul class="pagination">
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            
            <h3>Laravel Pagination Test</h3>
            <p>Testing Laravel's built-in pagination:</p>
            
            @php
                $testData = collect(range(1, 50))->map(function($i) {
                    return (object)['id' => $i, 'name' => "Item $i"];
                });
                $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
                    $testData->forPage(1, 10),
                    $testData->count(),
                    10,
                    1,
                    ['path' => request()->url(), 'pageName' => 'page']
                );
            @endphp
            
            <div class="d-flex justify-content-center">
                {{ $paginated->links() }}
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Pagination debug page loaded');
    
    // Test pagination clicks
    document.querySelectorAll('.pagination a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Pagination link clicked:', this.textContent.trim());
            alert('Pagination link clicked: ' + this.textContent.trim());
        });
    });
});
</script>
@endsection
