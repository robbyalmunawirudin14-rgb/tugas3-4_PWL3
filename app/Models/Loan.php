<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_npm',
        'loan_at',
        'return_at',
    ];

    protected function casts(): array
    {
        return [
            'loan_at'   => 'date',
            'return_at' => 'date',
        ];
    }

    // Relasi
    //Peminjaman dimiliki oleh satu user (via npm)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_npm', 'npm');
    }

    //Satu peminjaman memiliki banyak detail buku
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class, 'loan_id');
    }

    //Akses langsung ke buku-buku yang dipinjam (melalui loan_detail)
    public function books()
    {
        return $this->hasManyThrough(
            Book::class,
            LoanDetail::class,
            'loan_id',  // FK di loan_detail
            'id',       // FK di books
            'id',       // PK di loans
            'book_id'   // FK di loan_detail ke books
        );
    }

    // -------------------------
    // Accessor
    // -------------------------

    /**
     * Cek apakah peminjaman sudah melewati batas tanggal kembali
     */
    public function getIsOverdueAttribute(): bool
    {
        return now()->gt($this->return_at);
    }
}
