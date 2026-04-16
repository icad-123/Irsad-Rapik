<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Member;
use App\Models\Category;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'total_categories' => Category::count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_borrowings' => Borrowing::where('status', 'borrowed')
                ->where('due_date', '<', now()->toDateString())
                ->count(),
            'available_books' => Book::where('available_stock', '>', 0)->count(),
        ];

        $recent_borrowings = Borrowing::with(['book', 'member'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $popular_books = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recent_borrowings', 'popular_books'));
    }
}
