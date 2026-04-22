@extends('layouts.app')
@section('title', 'Catat Pengembalian')

@section('content')
<div class="card" style="max-width:550px">
    <div class="card-header"><h5 class="mb-0">Catat Pengembalian Buku</h5></div>
    <div class="card-body">
        <form action="{{ route('returns.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Detail Peminjaman</label>
                <select name="loan_detail_id" class="form-select @error('loan_detail_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Buku yang Dikembalikan --</option>
                    @foreach($loanDetails as $detail)
                    <option value="{{ $detail->id }}"
                        {{ old('loan_detail_id', request('loan_detail_id')) == $detail->id ? 'selected' : '' }}>
                        #{{ $detail->loan_id }} - {{ $detail->loan->user->full_name }} → {{ $detail->book->title }}
                    </option>
                    @endforeach
                </select>
                @error('loan_detail_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ada Denda?</label>
                <select name="charge" id="chargeSelect"
                        class="form-select @error('charge') is-invalid @enderror"
                        onchange="toggleAmount(this.value)" required>
                    <option value="0" {{ old('charge') == '0' ? 'selected' : '' }}>Tidak Ada Denda</option>
                    <option value="1" {{ old('charge') == '1' ? 'selected' : '' }}>Ada Denda</option>
                </select>
                @error('charge')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="amountField" style="{{ old('charge') == '1' ? '' : 'display:none' }}">
                <label class="form-label">Jumlah Denda (Rp)</label>
                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                       value="{{ old('amount', 0) }}" min="0">
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <a href="{{ route('returns.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-success">Simpan Pengembalian</button>
        </form>
    </div>
</div>

<script>
function toggleAmount(val) {
    document.getElementById('amountField').style.display = val == '1' ? '' : 'none';
    if (val != '1') document.querySelector('[name="amount"]').value = 0;
}
</script>
@endsection
