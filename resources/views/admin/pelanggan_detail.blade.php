@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">📦 Detail Pesanan Pelanggan</h2>
        <p class="text-muted mb-0">
            {{ $customer_name }} | {{ $phone }}
        </p>
    </div>
    <a href="/admin/pelanggan" class="btn btn-outline-dark btn-sm">
        ← Kembali
    </a>
    
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">

        <table class="table table-hover align-middle mb-0">
            <thead class="table-danger text-center">
                <tr>
                    <th>No</th>
                    <th>Kue</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $order->cake->name }}</td>
                    <td class="text-center">{{ $order->quantity }}</td>
                    <td class="text-end">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        {{ $order->created_at->format('d M Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Tidak ada pesanan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection
