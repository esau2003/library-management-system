<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EResource extends Model
{
    use HasFactory;
    protected $table = 'e_resources';
    protected $fillable = [
        'title', 'type', 'category_id', 'file_path', 'access_level',
        'uploaded_by', 'downloads_count',
    ];

    public function category() { return $this->belongsTo(Category::class); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
