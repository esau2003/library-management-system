<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;
    protected $fillable = ['borrowing_id', 'user_id', 'amount', 'reason', 'paid', 'paid_at'];

    protected function casts(): array
    {
        return ['paid' => 'boolean', 'paid_at' => 'datetime', 'amount' => 'decimal:2'];
    }

    public function borrowing() { return $this->belongsTo(Borrowing::class); }
    public function user() { return $this->belongsTo(User::class); }
}
