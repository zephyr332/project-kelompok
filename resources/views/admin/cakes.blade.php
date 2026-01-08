@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Kelola Stok Kue</h2>
            <p class="text-muted mb-0">Perbarui stok setiap kue yang dijual di toko Anda.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="/admin/dashboard" class="btn btn-outline-dark btn-sm">
                ← Kembali ke daftar produk
            </a>
            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#tambahKueModal">
                + Tambah Kue
            </button>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th width="100">Gambar</th>
                        <th width="150">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($cakes as $cake)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $cake->name }}</div>
                            <small class="text-muted">ID: {{ $cake->id }}</small>
                        </td>

                        <td>Rp {{ number_format($cake->price,0,',','.') }}</td>

                        <td class="text-center">
                            @if(!empty($cake->image))
                                <img
                                    src="{{ asset('images/cakes/' . rawurlencode($cake->image)) }}"
                                    alt="{{ $cake->name }}"
                                    style="width:70px; height:70px; object-fit:cover; border-radius:8px;"
                                >
                            @else
                                <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>


                        <td>
                            <form action="/admin/cakes/{{ $cake->id }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="stock" value="{{ $cake->stock }}"
                                    class="form-control form-control-sm text-center">
<td class="text-center">
    <a href="/admin/cakes/{{ $cake->id }}/edit" class="btn btn-sm btn-warning">
        Edit
    </a>

    <form action="/admin/cakes/{{ $cake->id }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button onclick="return confirm('Hapus produk ini?')" class="btn btn-sm btn-danger">
            Hapus
        </button>
    </form>
</td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection


{{-- Modal Tambah Kue --}}
<div class="modal fade" id="tambahKueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kue Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form action="/admin/cakes" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kue</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" name="stock" class="form-control" value="0" min="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Kue</label>
                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/jpeg,image/png"
                        >
                        <small class="text-muted">
                            Format .jpg / .jpeg / .png
                        </small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($cakes as $cake)
<div class="modal fade" id="editKueModal{{ $cake->id }}" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Kue</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="/admin/cakes/{{ $cake->id }}/edit"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Kue</label>
                        <input type="text" name="name"
                               value="{{ $cake->name }}"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price"
                               value="{{ $cake->price }}"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock"
                               value="{{ $cake->stock }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar (opsional)</label>
                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti gambar
                        </small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endforeach
