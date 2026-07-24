<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'member_code', 'student_id',
        'phone', 'faculty', 'avatar_path', 'membership_expires_at', 'is_suspended',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'membership_expires_at' => 'date',
            'is_suspended' => 'boolean',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isLibrarian(): bool { return $this->role === 'librarian'; }
    public function isStaff(): bool { return in_array($this->role, ['admin', 'librarian']); }

    public function borrowings() { return $this->hasMany(Borrowing::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function fines() { return $this->hasMany(Fine::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function readingRoomBookings() { return $this->hasMany(ReadingRoomBooking::class); }

    public function activeBorrowings()
    {
        return $this->borrowings()->whereNull('returned_at');
    }

    public function unpaidFines()
    {
        return $this->fines()->where('paid', false);
    }

    public function initials(): string
    {
        $parts = explode(' ', trim($this->name));
        return strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
    }
}
