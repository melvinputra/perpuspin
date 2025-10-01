<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get("search");
        
        $books = Book::when($search, function ($query, $search) {
            return $query->search($search);
        })
        ->orderBy("created_at", "desc")
        ->paginate(12);

        return view("admin.books.index", compact("books", "search"));
    }

    public function create()
    {
        return view("admin.books.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "author" => "required|string|max:255",
            "description" => "required|string",
            "isbn" => "nullable|string|unique:books,isbn",
            "publisher" => "nullable|string|max:255",
            "publish_year" => "nullable|integer|min:1900|max:" . date("Y"),
            "category" => "required|string|max:255",
            "stock" => "required|integer|min:0",
            "cover_image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            "pdf_file" => "nullable|mimes:pdf|max:25600", // 25MB
        ]);

        $book = new Book($request->all());
        $book->total_stock = $request->stock;

        // Handle cover image upload
        if ($request->hasFile("cover_image")) {
            $book->cover_image = $request->file("cover_image")->store("books/covers", "public");
        }

        // Handle PDF file upload
        if ($request->hasFile("pdf_file")) {
            $book->pdf_file = $request->file("pdf_file")->store("books/pdfs", "public");
        }

        $book->save();

        return redirect()->route("admin.books.index")
            ->with("success", "Buku berhasil ditambahkan!");
    }

    public function show(Book $book)
    {
        return view("admin.books.show", compact("book"));
    }

    public function edit(Book $book)
    {
        return view("admin.books.edit", compact("book"));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "author" => "required|string|max:255",
            "description" => "required|string",
            "isbn" => ["nullable", "string", Rule::unique("books", "isbn")->ignore($book->id)],
            "publisher" => "nullable|string|max:255",
            "publish_year" => "nullable|integer|min:1900|max:" . date("Y"),
            "category" => "required|string|max:255",
            "stock" => "required|integer|min:0",
            "cover_image" => "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
            "pdf_file" => "nullable|mimes:pdf|max:25600", // 25MB
        ]);

        // Handle cover image upload
        if ($request->hasFile("cover_image")) {
            if ($book->cover_image) {
                Storage::disk("public")->delete($book->cover_image);
            }
            $book->cover_image = $request->file("cover_image")->store("books/covers", "public");
        }

        // Handle PDF file upload
        if ($request->hasFile("pdf_file")) {
            if ($book->pdf_file) {
                Storage::disk("public")->delete($book->pdf_file);
            }
            $book->pdf_file = $request->file("pdf_file")->store("books/pdfs", "public");
        }

        $book->fill($request->except(["cover_image", "pdf_file"]));
        $book->total_stock = $request->stock; // Update total_stock if stock changes
        $book->save();

        return redirect()->route("admin.books.index")
            ->with("success", "Buku berhasil diperbarui!");
    }

    public function destroy(Book $book)
    {
        if ($book->cover_image) {
            Storage::disk("public")->delete($book->cover_image);
        }
        if ($book->pdf_file) {
            Storage::disk("public")->delete($book->pdf_file);
        }
        $book->delete();

        return redirect()->route("admin.books.index")
            ->with("success", "Buku berhasil dihapus!");
    }
}


