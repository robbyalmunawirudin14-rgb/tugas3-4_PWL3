<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'loanDetails.book'])->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $users = User::all();
        $books = Book::all();
        return view('loans.create', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_npm'  => 'required|exists:users,npm',
            'loan_at'   => 'required|date',
            'return_at' => 'required|date|after:loan_at',
            'book_ids'  => 'required|array|min:1',
            'book_ids.*'=> 'exists:books,id',
        ]);

        $loan = Loan::create([
            'user_npm'  => $request->user_npm,
            'loan_at'   => $request->loan_at,
            'return_at' => $request->return_at,
        ]);

        foreach ($request->book_ids as $bookId) {
            $loan->loanDetails()->create([
                'book_id'   => $bookId,
                'is_return' => false,
            ]);
        }

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['user', 'loanDetails.book', 'loanDetails.return']);
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $users = User::all();
        $books = Book::all();
        $loan->load('loanDetails');
        return view('loans.edit', compact('loan', 'users', 'books'));
    }

    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'user_npm'  => 'required|exists:users,npm',
            'loan_at'   => 'required|date',
            'return_at' => 'required|date|after:loan_at',
        ]);

        $loan->update($request->only(['user_npm', 'loan_at', 'return_at']));

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dihapus.');
    }
}
