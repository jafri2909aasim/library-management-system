<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // display the dashboard
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return $this->adminDashboard();
        } else {
            return $this->visitorDashboard();
        }
    }

    /**
     * Admin dashboard
     */
    private function adminDashboard()
    {
        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'visitor')->count();
        $totalBorrowings = Borrowing::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $overdueBorrowings = Borrowing::where('status', 'overdue')
            ->orWhere(function($query) {
                $query->where('status', 'borrowed')
                      ->where('due_date', '<', now()->toDateString());
            })->count();

        // Recent borrowings
        $recentBorrowings = Borrowing::with(['book', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Recent notifications
        $recentNotifications = Notification::with(['user', 'borrowing.book'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Monthly borrowing statistics
        $monthlyStats = Borrowing::select(
                DB::raw('strftime("%m", created_at) as month'),
                DB::raw('strftime("%Y", created_at) as year'),
                DB::raw('COUNT(*) as total_borrowings')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('dashboard.admin', compact(
            'totalBooks',
            'totalUsers', 
            'totalBorrowings',
            'activeBorrowings',
            'overdueBorrowings',
            'recentBorrowings',
            'recentNotifications',
            'monthlyStats'
        ));
    }

    // Visitor dashboard
    private function visitorDashboard()
    {
        $user = auth()->user();
        
        // User's current borrowings
        $currentBorrowings = $user->borrowings()
            ->with('book')
            ->where('status', 'borrowed')
            ->orderBy('due_date', 'asc')
            ->get();

        // User's borrowing history
        $borrowingHistory = $user->borrowings()
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // User's notifications
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Available books count
        $availableBooks = Book::where('available_copies', '>', 0)->count();

        // Recently added books
        $recentBooks = Book::with('category')
            ->where('available_copies', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('dashboard.visitor', compact(
            'currentBorrowings',
            'borrowingHistory',
            'notifications',
            'availableBooks',
            'recentBooks'
        ));
    }
}
