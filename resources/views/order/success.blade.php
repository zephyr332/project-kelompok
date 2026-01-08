@extends('layouts.app')

@section('content')
<div class="card p-4 shadow">
    <h3 class="text-success mb-3">Pesanan Berhasil 🎉</h3>

    <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
    <p><strong>Kue:</strong> {{ $order->cake->name }}</p>
    <p><strong>Jumlah:</strong> {{ $order->quantity }}</p>
    <p><strong>Total Bayar:</strong> Rp {{ number_format($order->cake->price, 0, ',', '.') }}

</p>
    <p><strong>Alamat:</strong> {{ $order->address }}</p>

    <a href="/home" class="btn btn-danger mt-3">Kembali ke Menu 🍰</a>
</div>
@endsection
