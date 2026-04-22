@extends('layouts.app')
@section('title', 'Detail Buku')

@section('content')
<div class="mb-3">
    <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>
<div class="row">
    <div class="col-md-3 mb-3">
        <img src="{{ asset('storage/' . $book->cover) }}" class="img-fluid rounded shadow-sm"
             onerror="this.src='https://via.placeholder.com/200x280?text=No+Cover'" alt="cover">
    </div>
    <div class="col-md-9">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $book->title }}</h5>
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">Edit</a>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th width="150">Pengarang</th><td>{{ $book->author }}</td></tr>
                    <tr><th>Tahun Terbit</th><td>{{ $book->year }}</td></tr>
                    <tr><th>Penerbit</th><td>{{ $book->publisher }}</td></tr>
                    <tr><th>Kota</th><td>{{ $book->city }}</td></tr>
                    <tr><th>Kategori</th><td><span class="badge bg-primary">{{ $book->category->category }}</span></td></tr>
                    <tr><th>Rak Buku</th><td>{{ $book->bookshelf->code }} - {{ $book->bookshelf->name }}</td></tr>
                </table>
            </div>
        </div>

        <h6>Riwayat Peminjaman Buku Ini</h6>
        <table class="table table-bordered table-sm">
            <thead class="table-dark">
                <tr><th>Peminjam</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($book->loanDetails as $detail)
                <tr>
                    <td>{{ $detail->loan->user->full_name }}</td>
                    <td>{{ $detail->loan->loan_at->format('d/m/Y') }}</td>
                    <td>{{ $detail->loan->return_at->format('d/m/Y') }}</td>
                    <td>
                        @if($detail->is_return)
                            <span class="badge bg-success">Dikembalikan</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted">Belum pernah dipinjam.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
