<?php

namespace App\Http\Controllers;

use App\Models\BookReturn;
use App\Models\LoanDetail;
use Illuminate\Http\Request;

class BookReturnController extends Controller
{
    public function index()
    {
        $returns = BookReturn::with(['loanDetail.book', 'loanDetail.loan.user'])->paginate(10);
        return view('returns.index', compact('returns'));
    }

    public function create()
    {
        // Hanya tampilkan detail peminjaman yang belum dikembalikan
        $loanDetails = LoanDetail::with(['loan.user', 'book'])
            ->where('is_return', false)
            ->get();
        return view('returns.create', compact('loanDetails'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'loan_detail_id' => 'required|exists:loan_detail,id|unique:returns,loan_detail_id',
            'charge'         => 'required|boolean',
            'amount'         => 'required|integer|min:0',
        ]);

        BookReturn::create($request->only(['loan_detail_id', 'charge', 'amount']));

        // Update status is_return di loan_detail
        LoanDetail::find($request->loan_detail_id)->update(['is_return' => true]);

        return redirect()->route('returns.index')->with('success', 'Pengembalian berhasil dicatat.');
    }

    public function show(BookReturn $return)
    {
        $return->load(['loanDetail.book', 'loanDetail.loan.user']);
        return view('returns.show', compact('return'));
    }

    public function edit(BookReturn $return)
    {
        $loanDetails = LoanDetail::with(['loan.user', 'book'])->get();
        return view('returns.edit', compact('return', 'loanDetails'));
    }

    public function update(Request $request, BookReturn $return)
    {
        $request->validate([
            'charge' => 'required|boolean',
            'amount' => 'required|integer|min:0',
        ]);

        $return->update($request->only(['charge', 'amount']));

        return redirect()->route('returns.index')->with('success', 'Data pengembalian berhasil diperbarui.');
    }

    public function destroy(BookReturn $return)
    {
        // Kembalikan status is_return ke false
        $return->loanDetail->update(['is_return' => false]);
        $return->delete();
        return redirect()->route('returns.index')->with('success', 'Data pengembalian berhasil dihapus.');
    }
}
