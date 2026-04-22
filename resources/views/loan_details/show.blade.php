@extends('layouts.app')
@section('title', 'Detail Item Peminjaman')

@section('content')
<div class="mb-3">
    <a href="{{ route('loan-details.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card mb-3" style="max-width:550px">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Item Peminjaman #{{ $loanDetail->id }}</h5>
        <a href="{{ route('loan-details.edit', $loanDetail) }}" class="btn btn-warning btn-sm">Edit</a>
    </div>
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr><th width="160">ID Peminjaman</th><td>#{{ $loanDetail->loan_id }}</td></tr>
            <tr><th>Peminjam</th><td>{{ $loanDetail->loan->user->full_name }} ({{ $loanDetail->loan->user->npm }})</td></tr>
            <tr><th>Buku</th><td>{{ $loanDetail->book->title }}</td></tr>
            <tr><th>Pengarang</th><td>{{ $loanDetail->book->author }}</td></tr>
            <tr><th>Status</th><td>
                @if($loanDetail->is_return)
                    <span class="badge bg-success">Dikembalikan</span>
                @else
                    <span class="badge bg-warning text-dark">Belum Dikembalikan</span>
                @endif
            </td></tr>
            <tr><th>Data Pengembalian</th><td>
                @if($loanDetail->return)
                    <a href="{{ route('returns.show', $loanDetail->return) }}" class="btn btn-sm btn-info">Lihat Pengembalian</a>
                @else
                    <a href="{{ route('returns.create') }}?loan_detail_id={{ $loanDetail->id }}" class="btn btn-sm btn-success">Proses Pengembalian</a>
                @endif
            </td></tr>
        </table>
    </div>
</div>
@endsection
