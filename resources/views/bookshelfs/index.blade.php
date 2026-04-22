@extends('layouts.app')
@section('title', 'Daftar Rak Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Rak Buku</h4>
    <a href="{{ route('bookshelfs.create') }}" class="btn btn-primary">+ Tambah Rak</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Kode</th>
                <th>Nama Rak</th>
                <th>Jumlah Buku</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookshelfs as $shelf)
            <tr>
                <td><span class="badge bg-dark">{{ $shelf->code }}</span></td>
                <td>{{ $shelf->name }}</td>
                <td><span class="badge bg-secondary">{{ $shelf->books_count }}</span></td>
                <td>
                    <a href="{{ route('bookshelfs.show', $shelf) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('bookshelfs.edit', $shelf) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('bookshelfs.destroy', $shelf) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus rak ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada rak buku.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $bookshelfs->links() }}
@endsection
