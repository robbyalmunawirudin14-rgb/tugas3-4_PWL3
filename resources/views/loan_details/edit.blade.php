@extends('layouts.app')
@section('title', 'Edit Detail Peminjaman')

@section('content')
<div class="card" style="max-width:500px">
    <div class="card-header"><h5 class="mb-0">Edit Detail Peminjaman</h5></div>
    <div class="card-body">
        <form action="{{ route('loan-details.update', $loanDetail) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Transaksi Peminjaman</label>
                <select name="loan_id" class="form-select @error('loan_id') is-invalid @enderror" required>
                    @foreach($loans as $loan)
                    <option value="{{ $loan->id }}" {{ old('loan_id', $loanDetail->loan_id) == $loan->id ? 'selected' : '' }}>
                        #{{ $loan->id }} - {{ $loan->user->full_name }} ({{ $loan->loan_at->format('d/m/Y') }})
                    </option>
                    @endforeach
                </select>
                @error('loan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Buku</label>
                <select name="book_id" class="form-select @error('book_id') is-invalid @enderror" required>
                    @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ old('book_id', $loanDetail->book_id) == $book->id ? 'selected' : '' }}>
                        {{ $book->title }} - {{ $book->author }}
                    </option>
                    @endforeach
                </select>
                @error('book_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status Pengembalian</label>
                <select name="is_return" class="form-select @error('is_return') is-invalid @enderror" required>
                    <option value="0" {{ old('is_return', $loanDetail->is_return ? '1' : '0') == '0' ? 'selected' : '' }}>Belum Dikembalikan</option>
                    <option value="1" {{ old('is_return', $loanDetail->is_return ? '1' : '0') == '1' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                </select>
                @error('is_return')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <a href="{{ route('loan-details.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection
