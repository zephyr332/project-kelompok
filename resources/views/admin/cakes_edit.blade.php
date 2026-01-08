@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4">Edit Produk Kue</h3>

    <form action="/admin/cakes/{{ $cake->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kue</label>
            <input type="text" name="name" class="form-control" value="{{ $cake->name }}" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" value="{{ $cake->price }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" value="{{ $cake->stock }}" min="0">
        </div>

        <div class="mb-3">
            <label>Gambar (opsional)</label><br>
            @if($cake->image)
                <img src="{{ asset('images/cakes/'.rawurlencode($cake->image)) }}"
                     width="120" class="mb-2 rounded">
            @endif
            <input type="file" name="image" class="form-control">
        </div>

        <div class="d-flex gap-2">
            <a href="/admin/cakes" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-danger">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
