@extends('layouts.app')
@section('title', 'Detail Pengembalian')

@section('content')
<div class="mb-3">
    <a href="{{ route('returns.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card" style="max-width:550px">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Pengembalian #{{ $return->id }}</h5>
        <a href="{{ route('returns.edit', $return) }}" class="btn btn-warning btn-sm">Edit</a>
    </div>
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr><th width="170">Peminjam</th>
                <td>{{ $return->loanDetail->loan->user->full_name }}
                    <small class="text-muted">({{ $return->loanDetail->loan->user->npm }})</small>
                </td>
            </tr>
            <tr><th>Buku</th><td>{{ $return->loanDetail->book->title }}</td></tr>
            <tr><th>Pengarang</th><td>{{ $return->loanDetail->book->author }}</td></tr>
            <tr><th>Tgl Pinjam</th><td>{{ $return->loanDetail->loan->loan_at->format('d F Y') }}</td></tr>
            <tr><th>Batas Kembali</th><td>{{ $return->loanDetail->loan->return_at->format('d F Y') }}</td></tr>
            <tr><th>Denda</th><td>
                @if($return->charge)
                    <span class="badge bg-danger">Ada Denda</span>
                @else
                    <span class="badge bg-success">Tidak Ada Denda</span>
                @endif
            </td></tr>
            <tr><th>Jumlah Denda</th><td>
                @if($return->charge)
                    <strong class="text-danger fs-5">Rp {{ number_format($return->amount, 0, ',', '.') }}</strong>
                @else
                    <span class="text-muted">-</span>
                @endif
            </td></tr>
        </table>
    </div>
</div>
@endsection
