<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\BorrowingController as AdminBorrowingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\BorrowingController as StudentBorrowingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get("/", function () {
    return view("dashboard");
});

Route::middleware(["auth", "verified"])->group(function () {
    Route::get("/dashboard", function () {
        if (Auth::user()->isAdmin()) {
            return redirect()->route("admin.dashboard");
        } else {
            return redirect()->route("student.dashboard");
        }
    })->name("dashboard");

    Route::get("/profile", [ProfileController::class, "edit"])->name("profile.edit");
    Route::patch("/profile", [ProfileController::class, "update"])->name("profile.update");
    Route::delete("/profile", [ProfileController::class, "destroy"])->name("profile.destroy");
});

// Admin Routes
Route::middleware(["auth", "role:admin"])->prefix("admin")->name("admin.")->group(function () {
    Route::get("/dashboard", [AdminDashboardController::class, "index"])->name("dashboard");
    Route::resource("/books", AdminBookController::class);
    Route::get("/borrowings", [AdminBorrowingController::class, "index"])->name("borrowings.index");
    Route::get("/borrowings/{borrowing}", [AdminBorrowingController::class, "show"])->name("borrowings.show");
    Route::post("/borrowings/{borrowing}/approve", [AdminBorrowingController::class, "approve"])->name("borrowings.approve");
    Route::post("/borrowings/{borrowing}/reject", [AdminBorrowingController::class, "reject"])->name("borrowings.reject");
    Route::post("/borrowings/{borrowing}/return", [AdminBorrowingController::class, "returnBook"])->name("borrowings.return");
    Route::resource("/users", AdminUserController::class);
    Route::get("/notifications", [AdminNotificationController::class, "index"])->name("notifications.index");
    Route::post("/notifications/{notification}/read", [AdminNotificationController::class, "markAsRead"])->name("notifications.markAsRead");
    Route::post("/notifications/read-all", [AdminNotificationController::class, "markAllAsRead"])->name("notifications.markAllAsRead");
    Route::delete("/notifications/{notification}", [AdminNotificationController::class, "destroy"])->name("notifications.destroy");
});

// Student Routes
Route::middleware(["auth", "role:siswa"])->prefix("student")->name("student.")->group(function () {
    Route::get("/dashboard", [StudentDashboardController::class, "index"])->name("dashboard");
    Route::get("/borrowings", [StudentBorrowingController::class, "index"])->name("borrowings.index"); // Add this line
    Route::post("/borrowings/{book}/borrow", [StudentBorrowingController::class, "borrow"])->name("borrowings.borrow");
    Route::post("/borrowings/{borrowing}/cancel", [StudentBorrowingController::class, "cancel"])->name("borrowings.cancel");
    Route::get("/borrowings/history", [StudentBorrowingController::class, "history"])->name("borrowings.history");
});

require __DIR__."/auth.php";


