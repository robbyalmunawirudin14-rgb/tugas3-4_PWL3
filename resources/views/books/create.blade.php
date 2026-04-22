@extends('layouts.app')
@section('title', 'Tambah Buku')

@section('content')
<div class="card" style="max-width:650px">
    <div class="card-header"><h5 class="mb-0">Tambah Buku</h5></div>
    <div class="card-body">
        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Pengarang</label>
                <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                       value="{{ old('author') }}" required>
                @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                           value="{{ old('year') }}" min="1900" max="{{ date('Y') }}" required>
                    @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Kota Terbit</label>
                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                           value="{{ old('city') }}" required>
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Penerbit</label>
                <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
                       value="{{ old('publisher') }}" required>
                @error('publisher')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->category }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Rak Buku</label>
                    <select name="bookshelf_id" class="form-select @error('bookshelf_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Rak --</option>
                        @foreach($bookshelfs as $shelf)
                        <option value="{{ $shelf->id }}" {{ old('bookshelf_id') == $shelf->id ? 'selected' : '' }}>
                            {{ $shelf->code }} - {{ $shelf->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('bookshelf_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Cover Buku</label>
                <input type="file" name="cover" class="form-control @error('cover') is-invalid @enderror"
                       accept="image/*">
                @error('cover')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
