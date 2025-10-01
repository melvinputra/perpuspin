<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create("books", function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->string("author");
            $table->text("description");
            $table->string("isbn")->unique()->nullable();
            $table->string("publisher")->nullable();
            $table->year("publish_year")->nullable();
            $table->string("category")->nullable();
            $table->integer("stock")->default(0);
            $table->integer("total_stock")->default(0); // Stok awal
            $table->string("cover_image")->nullable(); // Path gambar cover
            $table->string("pdf_file")->nullable(); // Path file PDF
            $table->enum("status", ["available", "unavailable"])->default("available");
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists("books");
    }
};

