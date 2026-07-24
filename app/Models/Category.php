<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug', 'shelf_prefix', 'description'];

    public function books() { return $this->hasMany(Book::class); }
    public function eResources() { return $this->hasMany(EResource::class); }
}
