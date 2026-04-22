@extends('layouts.app')
@section('title', 'Edit Pengembalian')

@section('content')
<div class="card" style="max-width:550px">
    <div class="card-header"><h5 class="mb-0">Edit Data Pengembalian</h5></div>
    <div class="card-body">
        <form action="{{ route('returns.update', $return) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Buku yang Dikembalikan</label>
                <input type="text" class="form-control" disabled
                       value="{{ $return->loanDetail->loan->user->full_name }} → {{ $return->loanDetail->book->title }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Ada Denda?</label>
                <select name="charge" id="chargeSelect"
                        class="form-select @error('charge') is-invalid @enderror"
                        onchange="toggleAmount(this.value)" required>
                    <option value="0" {{ old('charge', $return->charge ? '1' : '0') == '0' ? 'selected' : '' }}>Tidak Ada Denda</option>
                    <option value="1" {{ old('charge', $return->charge ? '1' : '0') == '1' ? 'selected' : '' }}>Ada Denda</option>
                </select>
                @error('charge')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="amountField" style="{{ old('charge', $return->charge) ? '' : 'display:none' }}">
                <label class="form-label">Jumlah Denda (Rp)</label>
                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                       value="{{ old('amount', $return->amount) }}" min="0">
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <a href="{{ route('returns.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui</button>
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
