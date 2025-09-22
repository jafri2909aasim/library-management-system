<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin')->except(['index', 'show', 'search']);
    }

    /** Display a listing of the resource */
    public function index(Request $request)
    {
        $query = Book::with('category');
        
        if ($request->has('search') && !empty($request->get('search'))) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && !empty($request->get('category'))) {
            $query->where('category_id', $request->get('category'));
        }

        //  show only available books if no search term is provided
        if (!$request->has('search') || empty($request->get('search'))) {
            $query->where('available_copies', '>', 0);
        }

        $books = $query->paginate(12);
        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    /*Show form for creating a new resource*/
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /* Store a newly created resource in storage like sqlite i used*/
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'total_copies' => 'required|integer|min:1',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        $data['available_copies'] = $request->total_copies;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('book-covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Book created successfully.');
    }

    /* to display the specified resource means category*/
    public function show(Book $book)
    {
        $book->load('category');
        return view('books.show', compact('book'));
    }

    /*edit specified resource.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /* Update the specified resource functionalities*/
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'total_copies' => 'required|integer|min:1',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();
        
        // based on current borrowings, calculate available copies of books
        $borrowedCount = $book->borrowings()->where('status', '!=', 'returned')->count();
        $data['available_copies'] = max(0, $request->total_copies - $borrowedCount);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('book-covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    // to remove
    public function destroy(Book $book)
    {
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }
        
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }

    //visitors search books 
    public function search(Request $request)
    {
        $query = Book::with('category');
        
        if ($request->has('search') && !empty($request->get('search'))) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && !empty($request->get('category'))) {
            $query->where('category_id', $request->get('category'));
        }

        // Only show available books if no search term is provided
        if (!$request->has('search') || empty($request->get('search'))) {
            $query->where('available_copies', '>', 0);
        }

        $books = $query->paginate(12);
        $categories = Category::all();

        return view('books.search', compact('books', 'categories'));
    }
}
