@extends('layouts.app')
@section('title', 'Detail Peminjaman')

@section('content')
<div class="mb-3">
    <a href="{{ route('loans.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Peminjaman #{{ $loan->id }}</h5>
        <div>
            <a href="{{ route('loans.edit', $loan) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Yakin hapus peminjaman ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless mb-0">
                    <tr><th width="150">Peminjam</th><td>{{ $loan->user->full_name }}</td></tr>
                    <tr><th>NPM</th><td>{{ $loan->user->npm }}</td></tr>
                    <tr><th>Email</th><td>{{ $loan->user->email }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless mb-0">
                    <tr><th width="150">Tgl Pinjam</th><td>{{ $loan->loan_at->format('d F Y') }}</td></tr>
                    <tr><th>Batas Kembali</th><td>{{ $loan->return_at->format('d F Y') }}</td></tr>
                    <tr><th>Status</th><td>
                        @if($loan->is_overdue && $loan->loanDetails->where('is_return', false)->count() > 0)
                            <span class="badge bg-danger">Terlambat</span>
                        @elseif($loan->loanDetails->where('is_return', false)->count() == 0)
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-warning text-dark">Aktif</span>
                        @endif
                    </td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<h5>Daftar Buku</h5>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr><th>#</th><th>Judul Buku</th><th>Pengarang</th><th>Status</th><th>Denda</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($loan->loanDetails as $detail)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $detail->book->title }}</td>
                <td>{{ $detail->book->author }}</td>
                <td>
                    @if($detail->is_return)
                        <span class="badge bg-success">Dikembalikan</span>
                    @else
                        <span class="badge bg-warning text-dark">Belum Dikembalikan</span>
                    @endif
                </td>
                <td>
                    @if($detail->return)
                        @if($detail->return->charge)
                            <span class="text-danger fw-bold">Rp {{ number_format($detail->return->amount, 0, ',', '.') }}</span>
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if(!$detail->is_return)
                        <a href="{{ route('returns.create') }}?loan_detail_id={{ $detail->id }}"
                           class="btn btn-sm btn-success">Kembalikan</a>
                    @else
                        <a href="{{ route('returns.show', $detail->return) }}" class="btn btn-sm btn-info">Lihat</a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
