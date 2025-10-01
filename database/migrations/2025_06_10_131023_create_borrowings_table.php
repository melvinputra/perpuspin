<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("borrowings", function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->constrained()->onDelete("cascade");
            $table->foreignId("book_id")->constrained()->onDelete("cascade");
            $table->enum("status", ["pending", "approved", "rejected", "returned", "overdue"])->default("pending");
            $table->datetime("requested_at")->useCurrent();
            $table->datetime("approved_at")->nullable();
            $table->datetime("due_date")->nullable(); // 7 hari setelah approved
            $table->datetime("returned_at")->nullable();
            $table->text("admin_notes")->nullable(); // Catatan admin saat approve/reject
            $table->boolean("penalty_applied")->default(false); // Apakah sudah kena penalty
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("borrowings");
    }
};

