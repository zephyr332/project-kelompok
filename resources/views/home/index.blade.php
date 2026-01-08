@extends('layouts.app')

@section('content')
<h2 class="text-center mb-3 fw-bold" style="color:#6f4e37;">
    Selamat Datang di Toko Kue Imu 🎂
</h2>

<p class="text-center mb-5 text-muted">
    Manisnya kue, mudahnya belanja
</p>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-3 g-4">
    @foreach($cakes as $cake)
        <div class="col">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-img-container position-relative overflow-hidden" style="height: 280px;">
                    <img src="{{ asset('images/cakes/' . $cake->image) }}"
                         class="card-img-top w-100 h-100 object-fit-cover"
                         style="object-fit: cover; object-position: center;"
                         alt="{{ $cake->name }}">
                </div>

                <div class="card-body d-flex flex-column text-center pt-3">
                    <h5 class="card-title mb-3 flex-grow-1">{{ $cake->name }}</h5>

                    <p class="price fw-bold fs-4 mb-3" style="color:#6f4e37;">
                        Rp {{ number_format($cake->price, 0, ',', '.') }}
                    </p>

                    <p class="mb-3">
                        Stok:
                        @if($cake->stock > 0)
                            <span class="fw-bold text-success fs-6">{{ $cake->stock }}</span>
                        @else
                            <span class="fw-bold text-danger fs-6">Habis</span>
                        @endif
                    </p>

                    @if($cake->stock > 0)
                        <a href="/order/{{ $cake->id }}" class="btn btn-brown w-100 mb-2">
                            🛒 Beli Sekarang
                        </a>
                    @else
                        <button class="btn btn-outline-secondary w-100" disabled>
                            Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
