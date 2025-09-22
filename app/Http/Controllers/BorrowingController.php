<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    //to display a listing of resource
    public function index(Request $request)
    {
        $query = Borrowing::with(['book', 'user']);
        
        if (auth()->user()->isAdmin()) {
            // if admin can see all borrowings
            if ($request->has('status')) {
                $query->where('status', $request->get('status'));
            }
        } else {
            // visitors can only see their own borrowings as per requirments
            $query->where('user_id', auth()->id());
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('borrowings.index', compact('borrowings'));
    }

   
    public function create()
    {
        $books = Book::where('available_copies', '>', 0)->get();
        return view('borrowings.create', compact('books'));
    }

    //Store
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string'
        ]);

        $book = Book::findOrFail($request->book_id);

        if (!$book->isAvailable()) {
            return redirect()->back()->with('error', 'This book is not available for borrowing.');
        }

        // Check if user already has this book borrowed
        $existingBorrowing = Borrowing::where('user_id', auth()->id())
            ->where('book_id', $request->book_id)
            ->where('status', 'borrowed')
            ->first();

        if ($existingBorrowing) {
            return redirect()->back()->with('error', 'You have already borrowed this book.');
        }

        DB::transaction(function () use ($request, $book) {
            // Create borrowing record
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'book_id' => $request->book_id,
                'borrowed_date' => now()->toDateString(),
                'due_date' => $request->due_date,
                'notes' => $request->notes,
                'status' => 'borrowed'
            ]);

            // Update book available copies
            $book->decrement('available_copies');

            // Create notification for admin
            Notification::create([
                'user_id' => auth()->id(),
                'borrowing_id' => $borrowing->id,
                'type' => 'borrowing_created',
                'title' => 'New Book Borrowed',
                'message' => auth()->user()->name . ' borrowed "' . $book->title . '"'
            ]);
        });

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully.');
    }

  
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'user']);
        
        // Check if user can view this borrowing
        if (!auth()->user()->isAdmin() && $borrowing->user_id !== auth()->id()) {
            abort(403);
        }

        return view('borrowings.show', compact('borrowing'));
    }

    //return borrowed book
    public function return(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return redirect()->back()->with('error', 'This book has already been returned.');
        }

        DB::transaction(function () use ($borrowing) {
            // Mark as returned
            $borrowing->markAsReturned();

            // Update book available copies
            $borrowing->book->increment('available_copies');

            // Create notification
            Notification::create([
                'user_id' => $borrowing->user_id,
                'borrowing_id' => $borrowing->id,
                'type' => 'book_returned',
                'title' => 'Book Returned',
                'message' => 'You have successfully returned "' . $borrowing->book->title . '"'
            ]);
        });

        return redirect()->route('borrowings.index')->with('success', 'Book returned successfully.');
    }

    // borrowing book as overdue
    public function markOverdue(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return redirect()->back()->with('error', 'Cannot mark non-borrowed book as overdue.');
        }

        $borrowing->update(['status' => 'overdue']);

        // Create overdue notification
        Notification::create([
            'user_id' => $borrowing->user_id,
            'borrowing_id' => $borrowing->id,
            'type' => 'overdue',
            'title' => 'Overdue Book',
            'message' => 'The book "' . $borrowing->book->title . '" is overdue. Please return it as soon as possible.'
        ]);

        return redirect()->back()->with('success', 'Book marked as overdue.');
    }

    // fetch overdue books
    public function overdue()
    {
        $overdueBorrowings = Borrowing::with(['book', 'user'])
            ->where('status', 'overdue')
            ->orWhere(function($query) {
                $query->where('status', 'borrowed')
                      ->where('due_date', '<', now()->toDateString());
            })
            ->orderBy('due_date', 'asc')
            ->paginate(15);

        return view('borrowings.overdue', compact('overdueBorrowings'));
    }
}
