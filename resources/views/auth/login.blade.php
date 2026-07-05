@extends('layouts.app')

@section('content')
<div class="login-box" style="width: 700px;">
    <div class="card card-outline card-primary shadow-lg overflow-hidden">
        <div class="row no-gutters">
            {{-- Bagian Kiri: Carousel Gambar --}}
            <div class="col-md-6 d-none d-md-block">
                <div id="loginCarousel" class="carousel slide h-100" data-ride="carousel" data-interval="3000">
                    <div class="carousel-inner h-100">
                        {{-- Gambar 1 --}}
                        <div class="carousel-item active h-100">
                            <img src="{{ asset('img/buku1.jpg') }}" class="d-block w-100 h-100" style="object-fit: cover;">
                        </div>
                        {{-- Gambar 2 --}}
                        <div class="carousel-item h-100">
                            <img src="{{ asset('img/buku2.jpg') }}" class="d-block w-100 h-100" style="object-fit: cover;">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Kanan: Form Login --}}
            <div class="col-md-6 p-4">
                <div class="text-center mb-4">
                    <h4><b>Login</b> Petugas</h4>
                    <p class="text-muted">Masuk untuk mengelola data</p>
                </div>

                {{-- Notifikasi Error --}}
                @if($errors->any()) 
                    <div class="alert alert-danger text-sm">
                        <i class="fas fa-ban pr-2"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.proses') }}" method="post">
                    @csrf
                    {{-- Input Username --}}
                    <div class="input-group mb-3">
                        <input type="text" name="name" class="form-control" placeholder="Username" autocomplete="off" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block">
                                Sign In
                            </button> 
                        </div>
                    </div>
                </form>

                <div class="mt-4 text-center">
                    <p class="mb-0 text-muted">Belum punya akun?</p>
                    <a href="{{ route('register') }}" class="text-primary"><b>Daftar Admin Baru</b></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection