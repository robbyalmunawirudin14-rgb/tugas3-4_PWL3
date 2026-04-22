<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDetail extends Model
{
    use HasFactory;

    protected $table = 'loan_detail';

    protected $fillable = [
        'loan_id',
        'book_id',
        'is_return',
    ];

    protected function casts(): array
    {
        return [
            'is_return' => 'boolean',
        ];
    }

    // Relasi
    //Detail peminjaman milik satu transaksi loan
    public function loan()
    {
        return $this->belongsTo(Loan::class, 'loan_id');
    }

    //Detail peminjaman merujuk ke satu buku
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    //Satu detail peminjaman bisa memiliki satu data pengembalian
    public function return()
    {
        return $this->hasOne(BookReturn::class, 'loan_detail_id');
    }
}
