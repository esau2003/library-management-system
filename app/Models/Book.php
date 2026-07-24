<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'isbn', 'call_number', 'category_id', 'publisher_id',
        'published_year', 'edition', 'description', 'cover_path',
        'shelf_location', 'average_rating', 'reviews_count', 'times_borrowed',
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function publisher() { return $this->belongsTo(Publisher::class); }
    public function authors() { return $this->belongsToMany(Author::class); }
    public function copies() { return $this->hasMany(BookCopy::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
    public function reviews() { return $this->hasMany(Review::class); }

    public function availableCopies()
    {
        return $this->copies()->where('status', 'available');
    }

    public function isAvailable(): bool
    {
        return $this->availableCopies()->exists();
    }

    public function totalCopies(): int
    {
        return $this->copies()->count();
    }

    public function activeQueueCount(): int
    {
        return $this->reservations()->whereIn('status', ['queued', 'ready'])->count();
    }

    public function authorNames(): string
    {
        return $this->authors->pluck('name')->join(', ');
    }
}
