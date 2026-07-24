<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_copy_id', 'user_id', 'issued_by', 'borrowed_at',
        'due_at', 'returned_at', 'renewed_count',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'due_at' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    public function bookCopy() { return $this->belongsTo(BookCopy::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function issuer() { return $this->belongsTo(User::class, 'issued_by'); }
    public function fine() { return $this->hasOne(Fine::class); }

    public function isOverdue(): bool
    {
        return is_null($this->returned_at) && $this->due_at->isPast();
    }

    public function daysOverdue(): int
    {
        if (!$this->isOverdue()) return 0;
        return (int) now()->startOfDay()->diffInDays($this->due_at);
    }

    public function daysRemaining(): int
    {
        if ($this->returned_at || $this->isOverdue()) return 0;
        return (int) now()->startOfDay()->diffInDays($this->due_at, false) * -1;
    }
}
