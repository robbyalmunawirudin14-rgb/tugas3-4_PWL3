<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookReturn extends Model
{
    use HasFactory;

    protected $table = 'returns';
    public $timestamps = false;

    protected $fillable = [
        'loan_detail_id',
        'charge',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'charge' => 'boolean',
            'amount' => 'integer',
        ];
    }

    // -------------------------
    // Relasi
    // -------------------------

    //Data pengembalian milik satu detail peminjaman
    public function loanDetail()
    {
        return $this->belongsTo(LoanDetail::class, 'loan_detail_id');
    }

    //Akses langsung ke buku via loanDetail
    public function book()
    {
        return $this->hasOneThrough(
            Book::class,
            LoanDetail::class,
            'id',       // FK di loan_detail (PK-nya sendiri)
            'id',       // PK di books
            'loan_detail_id', // FK di returns ke loan_detail
            'book_id'   // FK di loan_detail ke books
        );
    }
}
