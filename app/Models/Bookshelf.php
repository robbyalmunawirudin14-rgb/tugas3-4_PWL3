<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookshelf extends Model
{
    use HasFactory;

    
    public $timestamps = false;
    protected $table = 'bookshelfs';
    protected $fillable = [
        'code',
        'name',
    ];

    // Relasi
    //Satu rak buku memiliki banyak buku
    public function books()
    {
        return $this->hasMany(Book::class, 'bookshelf_id');
    }
}
