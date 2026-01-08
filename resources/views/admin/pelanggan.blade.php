@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- Header Atas --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">👥 Data Pelanggan</h2>
            <p class="text-muted mb-0">
                Rekap pelanggan berdasarkan riwayat pesanan yang masuk.
            </p>
        </div>

        <a href="/admin/dashboard" class="btn btn-outline-dark btn-sm">
            ← Kembali ke Dashboard
        </a>
    </div>

    {{-- Card --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Daftar Pelanggan</h5>
            <span class="badge bg-danger fs-6">{{ $pelanggan->count() ?? 0 }} pelanggan</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-danger text-center">
                        <tr>
                            <th width="60" class="fw-bold">No</th>
                            <th class="fw-bold">Nama Pelanggan</th>
                            <th class="fw-bold">No HP</th>
                            <th class="fw-bold">Alamat</th>
                            <th width="140" class="fw-bold">Total Pesanan</th>
                            <th width="160" class="fw-bold">Total Belanja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggan as $i => $p)
                        <tr class="border-bottom">
                            <td class="text-center fw-medium">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $p->customer_name }}</td>
                            <td>
                                <a href="tel:{{ $p->phone }}" class="text-decoration-none">
                                    {{ $p->phone }}
                                </a>
                            </td>
                            <td class="text-muted small">{{ Str::limit($p->address, 50) }}</td>
                            <td class="text-center">
                                <a href="/admin/pelanggan/{{ urlencode($p->customer_name) }}/{{ $p->phone }}"
                                   class="btn btn-sm btn-outline-danger d-block w-100 text-center">
                                    {{ $p->total_pesanan }} pesanan
                                </a>
                            </td>
                            <td class="text-end fw-semibold text-danger fs-6">
                                Rp {{ number_format($p->total_belanja, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <div class="py-4">
                                    <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                                    <p class="mb-0">Belum ada data pelanggan 😴</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0">
            {{-- Tombol Hapus di Bawah --}}
            <div class="d-flex justify-content-end">
                <form action="/admin/pelanggan/hapus-semua" method="POST" 
                      onsubmit="return confirm('Yakin hapus SEMUA data pelanggan? Tindakan ini tidak bisa dibatalkan!')"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        🗑️ Hapus Semua Pelanggan
                    </button>
                </form>
            </div>
            
            {{-- Info Footer --}}
            <div class="text-muted small mt-3 d-flex justify-content-between">
                <span>Data diambil otomatis dari tabel <strong>orders</strong>.</span>
                <span class="opacity-75">
                    Diperbarui: {{ now()->translatedFormat('d F Y H:i') }}
                </span>
            </div>
        </div>
    </div>

</div>
@endsection
