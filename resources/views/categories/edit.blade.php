@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')
<div class="card" style="max-width:450px">
    <div class="card-header"><h5 class="mb-0">Edit Kategori</h5></div>
    <div class="card-body">
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="category" class="form-control @error('category') is-invalid @enderror"
                       value="{{ old('category', $category->category) }}" required>
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection
