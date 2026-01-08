@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-lg border-0">
            <div class="card-body p-4">
                <h3 class="text-center text-danger fw-bold mb-3">
                    Login Toko Kue Imu 🎂
                </h3>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="/login">
                    @csrf
<input type="hidden" name="login_as" value="{{ request()->is('login/admin') ? 'admin' : 'user' }}">

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input 
                            type="email" 
                            name="email"
                            class="form-control" 
                            placeholder="Masukkan email"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input 
                            type="password" 
                            name="password"
                            class="form-control" 
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

                    <button class="btn btn-danger w-100">
                        Login
                    </button>
                    <p style="text-align:center; margin-top:15px;">
    Belum punya akun?
    <a href="/register" style="color:#dc3545; font-weight:bold;">
        Daftar di sini
    </a>
</p>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
