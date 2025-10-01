<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get("search");
        
        $books = Book::when($search, function ($query, $search) {
            return $query->search($search);
        })
        ->available()
        ->orderBy("title", "asc")
        ->paginate(12);

        $borrowings = Borrowing::where("user_id", auth()->id())
            ->whereIn("status", ["pending", "approved", "overdue"])
            ->with("book")
            ->latest()
            ->get();

        $notifications = Notification::where("user_id", auth()->id())
            ->unread()
            ->latest()
            ->take(5)
            ->get();

        return view("student.dashboard", compact("books", "borrowings", "notifications", "search"));
    }
}


