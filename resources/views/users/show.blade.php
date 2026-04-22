@extends('layouts.app')
@section('title', 'Detail Pengguna')

@section('content')
<div class="mb-3">
    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card mb-4" style="max-width:600px">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Pengguna</h5>
        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>
    </div>
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr><th width="150">NPM</th><td>{{ $user->npm }}</td></tr>
            <tr><th>Username</th><td>{{ $user->username }}</td></tr>
            <tr><th>Nama Lengkap</th><td>{{ $user->full_name }}</td></tr>
            <tr><th>Email</th><td>{{ $user->email }}</td></tr>
        </table>
    </div>
</div>

<h5>Riwayat Peminjaman</h5>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr><th>#</th><th>Tanggal Pinjam</th><th>Batas Kembali</th><th>Buku</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($user->loans as $loan)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $loan->loan_at->format('d/m/Y') }}</td>
                <td>{{ $loan->return_at->format('d/m/Y') }}</td>
                <td>
                    <ul class="mb-0 ps-3">
                        @foreach($loan->loanDetails as $detail)
                        <li>{{ $detail->book->title }}
                            @if($detail->is_return)
                                <span class="badge bg-success">Dikembalikan</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    @if($loan->is_overdue)
                        <span class="badge bg-danger">Terlambat</span>
                    @else
                        <span class="badge bg-success">Tepat Waktu</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
