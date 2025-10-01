<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function borrow(Request $request, Book $book)
    {
        if (!auth()->user()->isSiswa()) {
            return redirect()->back()->with("error", "Hanya siswa yang dapat meminjam buku.");
        }

        if (!$book->isAvailable()) {
            return redirect()->back()->with("error", "Buku tidak tersedia untuk dipinjam.");
        }

        // Check if student already has pending or approved borrowing for this book
        $existingBorrowing = Borrowing::where("user_id", auth()->id())
            ->where("book_id", $book->id)
            ->whereIn("status", ["pending", "approved"])
            ->first();

        if ($existingBorrowing) {
            return redirect()->back()->with("error", "Anda sudah memiliki peminjaman buku ini yang masih aktif atau menunggu persetujuan.");
        }

        $borrowing = Borrowing::create([
            "user_id" => auth()->id(),
            "book_id" => $book->id,
            "status" => "pending",
        ]);

        // Notify admin
        $adminUser = \App\Models\User::where("role", "admin")->first();
        if ($adminUser) {
            Notification::createBorrowRequest($adminUser->id, $borrowing);
        }

        return redirect()->back()->with("success", "Permintaan peminjaman buku berhasil dikirim. Menunggu persetujuan admin.");
    }

    public function cancel(Borrowing $borrowing)
    {
        if ($borrowing->user_id !== auth()->id()) {
            return redirect()->back()->with("error", "Anda tidak memiliki akses ke peminjaman ini.");
        }

        if ($borrowing->status !== "pending" && $borrowing->status !== "rejected") {
            return redirect()->back()->with("error", "Peminjaman tidak dapat dibatalkan pada status ini.");
        }

        $borrowing->delete();

        return redirect()->back()->with("success", "Peminjaman berhasil dibatalkan.");
    }

    public function history()
    {
        $borrowings = Borrowing::where("user_id", auth()->id())
            ->with("book")
            ->latest()
            ->paginate(10);

        return view("student.borrowings.history", compact("borrowings"));
    }

    public function index()
    {
        $borrowings = Borrowing::where('user_id', auth()->id())
            ->with(['book'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('student.borrowings.index', compact('borrowings'));
    }
}


