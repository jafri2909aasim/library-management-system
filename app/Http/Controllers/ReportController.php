<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    // fetch and show reports screen
    public function index()
    {
        $totalBooks = Book::count();
        $totalUsers = User::count();
        $totalBorrowings = Borrowing::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();

        return view('reports.index', compact(
            'totalBooks', 
            'totalUsers', 
            'totalBorrowings', 
            'activeBorrowings'
        ));
    }

    // top 10 most read books
    public function topBooks()
    {
        $topBooks = Book::with('category')
            ->withCount([
                'borrowings as total_borrowings',
                'borrowings as returned_borrowings' => function($query) {
                    $query->where('status', 'returned');
                }
            ])
            ->orderBy('total_borrowings', 'desc')
            ->take(10)
            ->get()
            ->map(function($book) {
                $book->borrow_count = $book->total_borrowings;
                return $book;
            });

        return view('reports.top-books', compact('topBooks'));
    }

    // to get top 10 active readers
    public function topReaders()
    {
        $topReaders = User::where('role', 'visitor')
            ->withCount([
                'borrowings as total_borrowings',
                'borrowings as current_borrowings' => function($query) {
                    $query->where('status', 'borrowed');
                },
                'borrowings as returned_books' => function($query) {
                    $query->where('status', 'returned');
                },
                'borrowings as overdue_books' => function($query) {
                    $query->where('status', 'overdue');
                }
            ])
            ->orderBy('total_borrowings', 'desc')
            ->take(10)
            ->get();

        return view('reports.top-readers', compact('topReaders'));
    }

}
