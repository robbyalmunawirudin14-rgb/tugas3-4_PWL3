@extends('layouts.app')
@section('title', 'Tambah Peminjaman')

@section('content')
<div class="card" style="max-width:650px">
    <div class="card-header"><h5 class="mb-0">Tambah Peminjaman</h5></div>
    <div class="card-body">
        <form action="{{ route('loans.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Peminjam (NPM)</label>
                <select name="user_npm" class="form-select @error('user_npm') is-invalid @enderror" required>
                    <option value="">-- Pilih Pengguna --</option>
                    @foreach($users as $user)
                    <option value="{{ $user->npm }}" {{ old('user_npm') == $user->npm ? 'selected' : '' }}>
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
                           value="{{ old('loan_at', date('Y-m-d')) }}" required>
                    @error('loan_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Batas Pengembalian</label>
                    <input type="date" name="return_at" class="form-control @error('return_at') is-invalid @enderror"
                           value="{{ old('return_at') }}" required>
                    @error('return_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Buku <small class="text-muted">(bisa lebih dari satu)</small></label>
                @error('book_ids')<div class="text-danger small mb-1">{{ $message }}</div>@enderror
                <div class="border rounded p-2" style="max-height:200px;overflow-y:auto">
                    @foreach($books as $book)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="book_ids[]"
                               value="{{ $book->id }}" id="book_{{ $book->id }}"
                               {{ in_array($book->id, old('book_ids', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="book_{{ $book->id }}">
                            {{ $book->title }} <small class="text-muted">- {{ $book->author }}</small>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('loans.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
