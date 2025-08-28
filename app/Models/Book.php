<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Jika tabelnya bernama 'books', ini opsional
    protected $table = 'books';

    // Kolom yang bisa diisi secara massal
  // Contoh Book.php
    protected $fillable = ['book_name', 'isbn', 'category_id', 'author_id', 'status'];


    // Relasi ke category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke author
    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
