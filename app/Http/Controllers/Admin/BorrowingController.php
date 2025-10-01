<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get("search");
        $status = $request->get("status");

        $borrowings = Borrowing::with(["user", "book"])
            ->when($search, function ($query, $search) {
                $query->whereHas("user", function ($q) use ($search) {
                    $q->where("name", "like", "%" . $search . "%")
                      ->orWhere("email", "like", "%" . $search . "%");
                })
                ->orWhereHas("book", function ($q) use ($search) {
                    $q->where("title", "like", "%" . $search . "%")
                      ->orWhere("author", "like", "%" . $search . "%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where("status", $status);
            })
            ->latest()
            ->paginate(10);

        return view("admin.borrowings.index", compact("borrowings", "search", "status"));
    }

    public function show(Borrowing $borrowing)
    {
        return view("admin.borrowings.show", compact("borrowing"));
    }

    public function approve(Request $request, Borrowing $borrowing)
    {
        if (!$borrowing->isPending()) {
            return redirect()->back()->with("error", "Peminjaman tidak dalam status pending.");
        }

        // Check book stock
        if ($borrowing->book->stock <= 0) {
            return redirect()->back()->with("error", "Stok buku tidak mencukupi.");
        }

        $borrowing->update([
            "status" => "approved",
            "approved_at" => Carbon::now(),
            "due_date" => Carbon::now()->addDays(7),
            "admin_notes" => $request->admin_notes,
        ]);

        // Decrease book stock
        $borrowing->book->decrement("stock");

        // Create notification for student
        Notification::createBorrowApproved($borrowing);

        return redirect()->route("admin.borrowings.index")
            ->with("success", "Peminjaman berhasil disetujui!");
    }

    public function reject(Request $request, Borrowing $borrowing)
    {
        if (!$borrowing->isPending()) {
            return redirect()->back()->with("error", "Peminjaman tidak dalam status pending.");
        }

        $borrowing->update([
            "status" => "rejected",
            "admin_notes" => $request->admin_notes,
        ]);

        // Create notification for student
        Notification::createBorrowRejected($borrowing, $request->admin_notes);

        return redirect()->route("admin.borrowings.index")
            ->with("success", "Peminjaman berhasil ditolak!");
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === "returned") {
            return redirect()->back()->with("error", "Buku sudah dikembalikan.");
        }

        $borrowing->update([
            "status" => "returned",
            "returned_at" => Carbon::now(),
        ]);

        // Increase book stock
        $borrowing->book->increment("stock");

        // Apply penalty if overdue
        if ($borrowing->isOverdue() && !$borrowing->penalty_applied) {
            $borrowing->user->decrement("poin", 50);
            $borrowing->update(["penalty_applied" => true]);
            // Optionally, create a notification for penalty
        }

        return redirect()->route("admin.borrowings.index")
            ->with("success", "Buku berhasil dikembalikan!");
    }
}


