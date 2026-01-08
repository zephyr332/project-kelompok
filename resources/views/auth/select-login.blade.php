@extends('layouts.app')

@section('content')
<div class="row justify-content-center text-center">
    <div class="col-md-8 fade-up">

        <!-- JUDUL -->
        <div class="title-frame fade-up">
    <h2>
        Selamat Datang di Toko Kue Imu 🎂
    </h2>

    <div class="title-decor"></div>

    <p>
        Manisnya kue, mudahnya belanja
    </p>
</div>


        <!-- DIVIDER -->
        <div class="mb-5">
            <span style="
                display:inline-block;
                width:70px;
                height:4px;
                background:#6f4e37;
                border-radius:10px;">
            </span>
        </div>

        <!-- CARD -->
        <div class="row justify-content-center gap-4">

            <!-- ADMIN -->
            <div class="col-md-5 fade-up delay-1">
                <div class="role-card shadow-sm">
                    <div class="role-icon">👨‍💼</div>
                    <h4 class="fw-bold mb-2">Admin</h4>
                    <p class="text-muted mb-4">
                        Login khusus pengelola toko
                    </p>
                    <a href="/login/admin" class="btn btn-brown w-100">
                        Login Admin
                    </a>
                </div>
            </div>

            <!-- PEMBELI -->
            <div class="col-md-5 fade-up delay-2">
                <div class="role-card shadow-sm">
                    <div class="role-icon">🛒</div>
                    <h4 class="fw-bold mb-2">Pembeli</h4>
                    <p class="text-muted mb-4">
                        Login untuk beli kue
                    </p>
                    <a href="/login/user" class="btn btn-danger w-100">
                        Login Pembeli
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
