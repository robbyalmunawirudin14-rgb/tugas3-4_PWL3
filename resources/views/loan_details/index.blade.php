@extends('layouts.app')
@section('title', 'Detail Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Detail Peminjaman</h4>
    <a href="{{ route('loan-details.create') }}" class="btn btn-primary">+ Tambah Detail</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>ID Pinjam</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loanDetails as $detail)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>#{{ $detail->loan_id }}</td>
                <td>{{ $detail->loan->user->full_name }}</td>
                <td>{{ $detail->book->title }}</td>
                <td>
                    @if($detail->is_return)
                        <span class="badge bg-success">Dikembalikan</span>
                    @else
                        <span class="badge bg-warning text-dark">Belum</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('loan-details.show', $detail) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('loan-details.edit', $detail) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('loan-details.destroy', $detail) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus detail ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada data detail peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $loanDetails->links() }}
@endsection
