<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'year',
        'publisher',
        'city',
        'cover',
        'bookshelf_id',
        'category_id',
    ];

    // Relasi

    // Buku ditempatkan di satu rak
    public function bookshelf()
    {
        return $this->belongsTo(Bookshelf::class, 'bookshelf_id');
    }

    //Buku termasuk dalam satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    //Buku bisa muncul di banyak detail peminjaman
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class, 'book_id');
    }
}
