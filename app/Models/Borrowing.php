<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'status',
        'requested_at',
        'approved_at',
        'due_date',
        'returned_at',
        'admin_notes',
        'penalty_applied',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'due_date' => 'datetime',
        'returned_at' => 'datetime',
        'penalty_applied' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function isReturned()
    {
        return $this->status === 'returned';
    }

    public function isOverdue()
    {
        return $this->status === 'overdue' || 
               ($this->isApproved() && $this->due_date && $this->due_date->isPast());
    }

    public function getDaysUntilDue()
    {
        if (!$this->due_date) return null;
        
        return Carbon::now()->diffInDays($this->due_date, false);
    }

    public function getDaysOverdue()
    {
        if (!$this->due_date || !$this->due_date->isPast()) return 0;
        
        return Carbon::now()->diffInDays($this->due_date);
    }

    public function getStatusBadgeClass()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'approved' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            'returned' => 'bg-blue-100 text-blue-800',
            'overdue' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusText()
    {
        return match($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'returned' => 'Dikembalikan',
            'overdue' => 'Terlambat',
            default => ucfirst($this->status),
        };
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue')
                    ->orWhere(function($q) {
                        $q->where('status', 'approved')
                          ->where('due_date', '<', Carbon::now());
                    });
    }
}


