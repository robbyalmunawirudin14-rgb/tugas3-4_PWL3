@extends('layouts.app')
@section('title', 'Daftar Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Peminjaman</h4>
    <a href="{{ route('loans.create') }}" class="btn btn-primary">+ Tambah Peminjaman</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Peminjam</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <strong>{{ $loan->user->full_name }}</strong>
                    <small class="text-muted d-block">{{ $loan->user->npm }}</small>
                </td>
                <td>{{ $loan->loan_at->format('d/m/Y') }}</td>
                <td>{{ $loan->return_at->format('d/m/Y') }}</td>
                <td>
                    @foreach($loan->loanDetails as $detail)
                        <span class="badge {{ $detail->is_return ? 'bg-success' : 'bg-secondary' }} me-1">
                            {{ Str::limit($detail->book->title, 20) }}
                        </span>
                    @endforeach
                </td>
                <td>
                    @if($loan->is_overdue && $loan->loanDetails->where('is_return', false)->count() > 0)
                        <span class="badge bg-danger">Terlambat</span>
                    @elseif($loan->loanDetails->where('is_return', false)->count() == 0)
                        <span class="badge bg-success">Selesai</span>
                    @else
                        <span class="badge bg-warning text-dark">Aktif</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('loans.edit', $loan) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus peminjaman ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted">Belum ada data peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $loans->links() }}
@endsection
