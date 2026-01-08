@extends('layouts.admin')

@section('content')
<div class="container-fluid py-3">

    <!-- JUDUL -->
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard Admin</h2>
        <p class="text-muted mb-0">
            Ringkasan aktivitas toko kue hari ini
        </p>
    </div>

    <!-- STATISTIK UTAMA -->
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm bg-danger text-white">
                <div class="card-body text-center">
                    <h6 class="mb-1">Total Produk</h6>
                    <h2 class="fw-bold mb-0">{{ $totalProduk }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm bg-warning text-dark">
                <div class="card-body text-center">
                    <h6 class="mb-1">Total Pesanan</h6>
                    <h2 class="fw-bold mb-0">{{ $totalPesanan }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm bg-success text-white">
                <div class="card-body text-center">
                    <h6 class="mb-1">Total Penghasilan</h6>
                    <h2 class="fw-bold mb-0">
                        Rp {{ number_format($penghasilan, 0, ',', '.') }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU CEPAT -->
    <div class="row mt-4 g-3">
        <div class="col-md-4 d-grid">
            <a href="/admin/pelanggan" class="btn btn-dark">
                🗣️ Data Pelanggan
            </a>
        </div>

        <div class="col-md-4 d-grid">
            <a href="/admin/orders" class="btn btn-danger">
                📋 Kelola Pesanan
            </a>
        </div>

        <div class="col-md-4 d-grid">
            <a href="/admin/cakes" class="btn btn-outline-danger">
                🍰 Kelola Stok Kue
            </a>
        </div>
    </div>

    <!-- DATA TERBARU -->
    <div class="row mt-5 g-4">

        <!-- PESANAN TERBARU -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">
                    📋 Pesanan Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Pelanggan</th>
                                    <th>Kue</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pesananTerbaru as $order)
                                    <tr>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>{{ $order->cake->name }}</td>
                                        <td>{{ $order->quantity }}</td>
                                        <td>
                                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                        </td>
                                        <td class="text-muted small">
                                            {{ $order->created_at->format('d M Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">
                                            Belum ada pesanan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- STOK KUE -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">
                    🍰 Stok Kue Terkini
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Kue</th>
                                <th class="text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stokKue as $cake)
                                <tr>
                                    <td>{{ $cake->name }}</td>
                                    <td class="text-center">
                                        @if($cake->stock > 0)
                                            <span class="badge bg-success">
                                                {{ $cake->stock }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                Habis
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
