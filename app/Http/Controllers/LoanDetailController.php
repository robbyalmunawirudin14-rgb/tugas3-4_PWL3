<?php

namespace App\Http\Controllers;

use App\Models\LoanDetail;
use App\Models\Loan;
use App\Models\Book;
use Illuminate\Http\Request;

class LoanDetailController extends Controller
{
    public function index()
    {
        $loanDetails = LoanDetail::with(['loan.user', 'book'])->paginate(10);
        return view('loan_details.index', compact('loanDetails'));
    }

    public function create()
    {
        $loans = Loan::with('user')->get();
        $books = Book::all();
        return view('loan_details.create', compact('loans', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'loan_id'   => 'required|exists:loans,id',
            'book_id'   => 'required|exists:books,id',
            'is_return' => 'required|boolean',
        ]);

        LoanDetail::create($request->only(['loan_id', 'book_id', 'is_return']));

        return redirect()->route('loan-details.index')->with('success', 'Detail peminjaman berhasil ditambahkan.');
    }

    public function show(LoanDetail $loanDetail)
    {
        $loanDetail->load(['loan.user', 'book', 'return']);
        return view('loan_details.show', compact('loanDetail'));
    }

    public function edit(LoanDetail $loanDetail)
    {
        $loans = Loan::with('user')->get();
        $books = Book::all();
        return view('loan_details.edit', compact('loanDetail', 'loans', 'books'));
    }

    public function update(Request $request, LoanDetail $loanDetail)
    {
        $request->validate([
            'loan_id'   => 'required|exists:loans,id',
            'book_id'   => 'required|exists:books,id',
            'is_return' => 'required|boolean',
        ]);

        $loanDetail->update($request->only(['loan_id', 'book_id', 'is_return']));

        return redirect()->route('loan-details.index')->with('success', 'Detail peminjaman berhasil diperbarui.');
    }

    public function destroy(LoanDetail $loanDetail)
    {
        $loanDetail->delete();
        return redirect()->route('loan-details.index')->with('success', 'Detail peminjaman berhasil dihapus.');
    }
}
