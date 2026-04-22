@extends('layouts.app')
@section('title', 'Detail Kategori')

@section('content')
<div class="mb-3">
    <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card mb-4" style="max-width:500px">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $category->category }}</h5>
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">Edit</a>
    </div>
    <div class="card-body">
        <p class="mb-0 text-muted">Total buku: <strong>{{ $category->books->count() }}</strong></p>
    </div>
</div>

<h5>Buku dalam Kategori Ini</h5>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr><th>#</th><th>Judul</th><th>Pengarang</th><th>Tahun</th><th>Rak</th></tr>
        </thead>
        <tbody>
            @forelse($category->books as $book)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->year }}</td>
                <td>{{ $book->bookshelf->code ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada buku di kategori ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
