<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("notifications", function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained()->onDelete("cascade"); // Untuk siapa notifikasi
            $table->string("title");
            $table->text("message");
            $table->enum("type", ["borrow_request", "borrow_approved", "borrow_rejected", "due_reminder", "overdue_warning"]);
            $table->json("data")->nullable(); // Data tambahan (book_id, borrowing_id, dll)
            $table->boolean("is_read")->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("notifications");
    }
};

