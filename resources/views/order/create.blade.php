@extends('layouts.app')

@section('content')

<h3 class="mb-3">Pesan {{ $cake->name }} 🎂</h3>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<p class="fw-bold">
    Harga Satuan:
    <span class="text-danger">
        Rp {{ number_format($cake->price, 0, ',', '.') }}

    </span>
</p>

<form method="POST" action="/order">
    @csrf

    <input type="hidden" name="cake_id" value="{{ $cake->id }}">

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input 
            type="text" 
            name="customer_name"
            class="form-control"
            placeholder="Masukkan nama lengkap"
            required
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Jumlah</label>
        <input 
            type="number" 
            name="quantity" 
            class="form-control"
            min="1"
            required
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Total Harga</label>
        <input 
            type="text" 
            id="total_price"
            class="form-control"
            readonly
            value="Rp 0"
        >
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea 
            name="address" 
            class="form-control" 
            required
        ></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">No HP</label>
        <input 
            type="text" 
            name="phone" 
            class="form-control" 
            required
        >
    </div>

    <button class="btn btn-danger w-100">
        Pesan Sekarang
    </button>
</form>

<script>
    const price = {{ $cake->price }};
    const qtyInput = document.querySelector('input[name="quantity"]');
    const totalInput = document.getElementById('total_price');

    qtyInput.addEventListener('input', function () {
        const qty = this.value || 0;
        const total = price * qty;
        totalInput.value = 'Rp ' + total.toLocaleString('id-ID');
    });
</script>

@endsection
