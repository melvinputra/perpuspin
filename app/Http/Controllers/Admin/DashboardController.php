<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get("search");
        
        // Get statistics
        $totalBooks = Book::count();
        $totalBorrowed = Borrowing::whereIn("status", ["approved", "overdue"])->count();
        $totalStudents = User::where("role", "siswa")->count();
        $pendingRequests = Borrowing::where("status", "pending")->count();
        
        // Get books with search functionality
        $books = Book::when($search, function ($query, $search) {
            return $query->search($search);
        })
        ->orderBy("created_at", "desc")
        ->paginate(12);

        // Get recent notifications
        $notifications = Notification::where("user_id", auth()->id())
            ->unread()
            ->latest()
            ->take(5)
            ->get();

        // Get recent borrowings
        $recentBorrowings = Borrowing::with(["user", "book"])
            ->latest()
            ->take(5)
            ->get();

        return view("admin.dashboard", compact(
            "books",
            "totalBooks",
            "totalBorrowed",
            "totalStudents",
            "pendingRequests",
            "notifications",
            "recentBorrowings",
            "search"
        ));
    }
}


