@extends('layouts.app')
@section('title', 'Edit Buku')

@section('content')
<div class="card" style="max-width:650px">
    <div class="card-header"><h5 class="mb-0">Edit Buku</h5></div>
    <div class="card-body">
        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $book->title) }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Pengarang</label>
                <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                       value="{{ old('author', $book->author) }}" required>
                @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                           value="{{ old('year', $book->year) }}" min="1900" max="{{ date('Y') }}" required>
                    @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Kota Terbit</label>
                    <input type="text" name="city" class="form-control @error('city') is-invalid @enderror"
                           value="{{ old('city', $book->city) }}" required>
                    @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Penerbit</label>
                <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
                       value="{{ old('publisher', $book->publisher) }}" required>
                @error('publisher')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->category }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col mb-3">
                    <label class="form-label">Rak Buku</label>
                    <select name="bookshelf_id" class="form-select @error('bookshelf_id') is-invalid @enderror" required>
                        @foreach($bookshelfs as $shelf)
                        <option value="{{ $shelf->id }}" {{ old('bookshelf_id', $book->bookshelf_id) == $shelf->id ? 'selected' : '' }}>
                            {{ $shelf->code }} - {{ $shelf->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('bookshelf_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Cover Buku</label>
                @if($book->cover && $book->cover !== 'no-cover.jpg')
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $book->cover) }}" style="height:80px;object-fit:cover" alt="cover saat ini">
                    <small class="text-muted d-block">Cover saat ini</small>
                </div>
                @endif
                <input type="file" name="cover" class="form-control @error('cover') is-invalid @enderror" accept="image/*">
                @error('cover')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection
