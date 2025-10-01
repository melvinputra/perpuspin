<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'isbn',
        'publisher',
        'publish_year',
        'category',
        'stock',
        'total_stock',
        'cover_image',
        'pdf_file',
        'status',
    ];

    protected $casts = [
        'publish_year' => 'integer',
    ];

    // Relationships
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    // Helper methods
    public function isAvailable()
    {
        return $this->status === 'available' && $this->stock > 0;
    }

    public function getBorrowedCount()
    {
        return $this->total_stock - $this->stock;
    }

    public function getActiveBorrowingsCount()
    {
        return $this->borrowings()
            ->whereIn('status', ['pending', 'approved'])
            ->count();
    }

    public function getCoverImageUrl()
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return asset('images/default-book-cover.png');
    }

    public function getPdfUrl()
    {
        if ($this->pdf_file) {
            return asset('storage/' . $this->pdf_file);
        }
        return null;
    }

    public function hasPdf()
    {
        return !empty($this->pdf_file) && Storage::exists('public/' . $this->pdf_file);
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('author', 'like', '%' . $search . '%')
              ->orWhere('category', 'like', '%' . $search . '%');
        });
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('stock', '>', 0);
    }
}


