@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Daftar Pesanan Masuk</h2>
            <p class="text-muted mb-0">
                Lihat seluruh pesanan yang masuk dari pelanggan toko kue.
            </p>
        </div>

        <a href="/admin/dashboard" class="btn btn-outline-dark btn-sm">
            ← Kembali ke Dashboard
        </a>
    </div>

    {{-- Card --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">📋 Data Pesanan</h5>
            <span class="text-muted small">Kelola status pesanan dengan cepat dari tabel ini.</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-danger">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Kue</th>
                            <th width="80" class="text-center">Jumlah</th>
                            <th width="150">Total Harga</th>
                            <th>Alamat</th>
                            <th width="130">No HP</th>
                            <th width="220">Status & Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $order->customer_name }}
                                </td>

                                <td>
                                    {{ $order->cake->name }}
                                </td>

                                <td class="text-center">
                                    {{ $order->quantity }}
                                </td>

                                <td class="fw-semibold text-danger">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $order->address }}
                                </td>

                                <td>
                                    {{ $order->phone }}
                                </td>

                                {{-- Status + Aksi dalam satu kolom agar rapi --}}
                                <td>
                                    <div class="d-flex flex-column gap-2">
                                        <div>
                                            @if($order->status == 'baru')
                                                <span class="badge bg-secondary">Baru</span>
                                            @elseif($order->status == 'diproses')
                                                <span class="badge bg-warning text-dark">Diproses</span>
                                            @elseif($order->status == 'diterima')
                                                <span class="badge bg-success">Diterima</span>
                                            @else
                                                <span class="badge bg-danger">Dibatalkan</span>
                                            @endif
                                        </div>

                                        <div class="d-flex flex-wrap gap-2">
                                            @if($order->status == 'baru')
                                                <form action="{{ route('admin.order.proses', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="btn btn-sm btn-warning">
                                                        Proses
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.order.batal', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        Batal
                                                    </button>
                                                </form>

                                            @elseif($order->status == 'diproses')
                                                <form action="{{ route('admin.order.terima', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="btn btn-sm btn-success">
                                                        Selesai
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.order.batal', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="btn btn-sm btn-outline-danger">
                                                        Batal
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-muted small">
                                                    Tidak ada aksi tersedia.
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0 text-muted small">
            Data pesanan diperbarui otomatis saat pelanggan melakukan pemesanan di toko kue Anda.
        </div>
    </div>

</div>
@endsection
