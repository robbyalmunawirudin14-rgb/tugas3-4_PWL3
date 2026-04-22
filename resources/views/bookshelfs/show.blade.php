@extends('layouts.app')
@section('title', 'Detail Rak Buku')

@section('content')
<div class="mb-3">
    <a href="{{ route('bookshelfs.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card mb-4" style="max-width:500px">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Rak: <span class="badge bg-dark">{{ $bookshelf->code }}</span> {{ $bookshelf->name }}</h5>
        <a href="{{ route('bookshelfs.edit', $bookshelf) }}" class="btn btn-warning btn-sm">Edit</a>
    </div>
    <div class="card-body">
        <p class="mb-0 text-muted">Total buku: <strong>{{ $bookshelf->books->count() }}</strong></p>
    </div>
</div>

<h5>Buku di Rak Ini</h5>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr><th>#</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Tahun</th></tr>
        </thead>
        <tbody>
            @forelse($bookshelf->books as $book)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                <td>{{ $book->author }}</td>
                <td><span class="badge bg-primary">{{ $book->category->category }}</span></td>
                <td>{{ $book->year }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada buku di rak ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
