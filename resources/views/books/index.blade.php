@extends('layouts.app')
@section('title', 'Daftar Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Buku</h4>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Cover</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Rak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
            <tr>
                <td>
                    <img src="{{ asset('storage/' . $book->cover) }}" alt="cover"
                         style="width:50px;height:65px;object-fit:cover"
                         onerror="this.src='https://via.placeholder.com/50x65?text=No+Cover'">
                </td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>{{ $book->year }}</td>
                <td><span class="badge bg-primary">{{ $book->category->category }}</span></td>
                <td>{{ $book->bookshelf->code }} - {{ $book->bookshelf->name }}</td>
                <td>
                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus buku ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted">Belum ada buku.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $books->links() }}
@endsection
