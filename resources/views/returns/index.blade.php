@extends('layouts.app')
@section('title', 'Daftar Pengembalian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Pengembalian</h4>
    <a href="{{ route('returns.create') }}" class="btn btn-primary">+ Catat Pengembalian</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Denda</th>
                <th>Jumlah Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($returns as $return)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $return->loanDetail->loan->user->full_name }}</td>
                <td>{{ $return->loanDetail->book->title }}</td>
                <td>
                    @if($return->charge)
                        <span class="badge bg-danger">Ada Denda</span>
                    @else
                        <span class="badge bg-success">Tidak Ada</span>
                    @endif
                </td>
                <td>
                    @if($return->charge)
                        <strong class="text-danger">Rp {{ number_format($return->amount, 0, ',', '.') }}</strong>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('returns.show', $return) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('returns.edit', $return) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('returns.destroy', $return) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus data pengembalian ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada data pengembalian.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $returns->links() }}
@endsection
