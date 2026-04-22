@extends('layouts.app')
@section('title', 'Edit Peminjaman')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-header"><h5 class="mb-0">Edit Peminjaman</h5></div>
    <div class="card-body">
        <form action="{{ route('loans.update', $loan) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Peminjam</label>
                <select name="user_npm" class="form-select @error('user_npm') is-invalid @enderror" required>
                    @foreach($users as $user)
                    <option value="{{ $user->npm }}" {{ old('user_npm', $loan->user_npm) == $user->npm ? 'selected' : '' }}>
                        {{ $user->npm }} - {{ $user->full_name }}
                    </option>
                    @endforeach
                </select>
                @error('user_npm')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" name="loan_at" class="form-control @error('loan_at') is-invalid @enderror"
                           value="{{ old('loan_at', $loan->loan_at->format('Y-m-d')) }}" required>
                    @error('loan_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Batas Pengembalian</label>
                    <input type="date" name="return_at" class="form-control @error('return_at') is-invalid @enderror"
                           value="{{ old('return_at', $loan->return_at->format('Y-m-d')) }}" required>
                    @error('return_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Buku yang Dipinjam</label>
                <ul class="list-group">
                    @foreach($loan->loanDetails as $detail)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $detail->book->title }}
                        @if($detail->is_return)
                            <span class="badge bg-success">Dikembalikan</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum</span>
                        @endif
                    </li>
                    @endforeach
                </ul>
                <small class="text-muted">Untuk mengubah buku, kelola melalui menu Detail Peminjaman.</small>
            </div>

            <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection
