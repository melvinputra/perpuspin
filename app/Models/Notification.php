<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'data',
        'is_read',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public function getIconClass()
    {
        return match($this->type) {
            'borrow_request' => 'fas fa-book text-blue-500',
            'borrow_approved' => 'fas fa-check-circle text-green-500',
            'borrow_rejected' => 'fas fa-times-circle text-red-500',
            'due_reminder' => 'fas fa-clock text-yellow-500',
            'overdue_warning' => 'fas fa-exclamation-triangle text-red-500',
            default => 'fas fa-bell text-gray-500',
        };
    }

    public function getBadgeClass()
    {
        return match($this->type) {
            'borrow_request' => 'bg-blue-100 text-blue-800',
            'borrow_approved' => 'bg-green-100 text-green-800',
            'borrow_rejected' => 'bg-red-100 text-red-800',
            'due_reminder' => 'bg-yellow-100 text-yellow-800',
            'overdue_warning' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Static methods untuk create notification
    public static function createBorrowRequest($adminUserId, $borrowing)
    {
        return self::create([
            'user_id' => $adminUserId,
            'title' => 'Permintaan Peminjaman Buku Baru',
            'message' => "Siswa {$borrowing->user->name} meminta untuk meminjam buku '{$borrowing->book->title}'",
            'type' => 'borrow_request',
            'data' => [
                'borrowing_id' => $borrowing->id,
                'book_id' => $borrowing->book_id,
                'user_id' => $borrowing->user_id,
            ],
        ]);
    }

    public static function createBorrowApproved($borrowing)
    {
        return self::create([
            'user_id' => $borrowing->user_id,
            'title' => 'Peminjaman Disetujui',
            'message' => "Peminjaman buku '{$borrowing->book->title}' telah disetujui. Harap kembalikan sebelum " . $borrowing->due_date->format('d M Y'),
            'type' => 'borrow_approved',
            'data' => [
                'borrowing_id' => $borrowing->id,
                'book_id' => $borrowing->book_id,
                'due_date' => $borrowing->due_date->toDateString(),
            ],
        ]);
    }

    public static function createBorrowRejected($borrowing, $reason = null)
    {
        $message = "Peminjaman buku '{$borrowing->book->title}' ditolak.";
        if ($reason) {
            $message .= " Alasan: {$reason}";
        }

        return self::create([
            'user_id' => $borrowing->user_id,
            'title' => 'Peminjaman Ditolak',
            'message' => $message,
            'type' => 'borrow_rejected',
            'data' => [
                'borrowing_id' => $borrowing->id,
                'book_id' => $borrowing->book_id,
                'reason' => $reason,
            ],
        ]);
    }
}


