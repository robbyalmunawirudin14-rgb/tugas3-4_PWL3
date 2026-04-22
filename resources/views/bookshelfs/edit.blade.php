@extends('layouts.app')
@section('title', 'Edit Rak Buku')

@section('content')
<div class="card" style="max-width:450px">
    <div class="card-header"><h5 class="mb-0">Edit Rak Buku</h5></div>
    <div class="card-body">
        <form action="{{ route('bookshelfs.update', $bookshelf) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kode Rak</label>
                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                       value="{{ old('code', $bookshelf->code) }}" maxlength="10" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Rak</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $bookshelf->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('bookshelfs.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection
