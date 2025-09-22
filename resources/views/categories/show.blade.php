@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-12 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>{{ $category->name }}</h2>
                <a href="{{ route('categories.index') }}">
                    <i class="fas fa-arrow-left"></i> Back to Categories
                </a>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <h5>Details</h5>
                    <dl class="row">
                        <dt class="col-sm-3">Name:</dt>
                        <dd class="col-sm-9">{{ $category->name }}</dd>
                        
                        <dt class="col-sm-3">Description:</dt>
                        <dd class="col-sm-9">{{ $category->description ?: 'No description provided' }}</dd>
                        
                        <dt class="col-sm-3">Books Count:</dt>
                        <dd class="col-sm-9">
                            <span class="fs-6">{{ $category->books->count() }}</span>
                        </dd>
                        
                        <dt class="col-sm-3">Created:</dt>
                        <dd class="col-sm-9">{{ $category->created_at->format('F d, Y \a\t g:i A') }}</dd>
                        
                        <dt class="col-sm-3">Last Updated:</dt>
                        <dd class="col-sm-9">{{ $category->updated_at->format('F d, Y \a\t g:i A') }}</dd>
                    </dl>

                    @if($category->books->count() > 0)
                    <div class="mt-4">
                        <h5>Books in this type of Category</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Author</th>
                                        <th>Available</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->books as $book)
                                        <tr>
                                            <td>
                                                <strong>{{ $book->title }}</strong>
                                            </td>
                                            <td>{{ $book->author }}</td>
                                            <td>
                                                @if($book->isAvailable())
                                                    <span class="text-success">Available</span>
                                                @else
                                                    <span class="text-warning">Not Available</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @else
                        <div class="mt-4">
                            <div class="text-center py-5">
                                <h5 class="text-muted">No books in this category</h5>
                                <p class="text-muted">Books will appear here when they are assigned to this type of category.</p>
                            </div>
                        </div>
                    @endif
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h6>Stats</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <div class="stats-number">{{ $category->books->count() }}</div>
                                <div class="text-muted">Total Books</div>
                            </div>
                            
                            <div class="text-center mb-3">
                                <div class="stats-number">{{ $category->books->where('available_copies', '>', 0)->count() }}</div>
                                <div class="text-muted">Available Books</div>
                            </div>
                            
                            <div class="text-center">
                                <div class="stats-number">{{ $category->books->where('available_copies', '=', 0)->count() }}</div>
                                <div class="text-muted">Borrowed Books</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
