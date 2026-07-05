@extends('layouts.app')

@section('content')
<div class="login-box" style="width: 800px;">
    <div class="card card-outline card-primary shadow-lg overflow-hidden">
        <div class="row no-gutters">
            
            <div class="col-md-6 d-none d-md-block">
                <img src="{{ asset('img/buku2.jpg') }}" class="img-fluid h-100" style="object-fit: cover; min-height: 500px;">
            </div>

            <div class="col-md-6">
                <div class="card-body login-card-body h-100">
                    <div class="text-center mb-4">
                        <h1 class="h3"><b>Daftar</b>Admin</h1>
                        <p class="text-muted">Buat akun petugas baru</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-ban pr-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('register.proses') }}" method="post">
                        @csrf
                        {{-- Nama Admin --}}
                        <div class="input-group mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Username" autocomplete="off" required>
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-user"></span></div>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="input-group mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" autocomplete="off" required>
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="input-group mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-lock"></span></div>
                            </div>
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="input-group mb-3">
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi Password" required>
                            <div class="input-group-append">
                                <div class="input-group-text"><span class="fas fa-check-double"></span></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
                            </div>
                        </div>
                    </form>

                    <p class="mb-0 mt-4 text-center">
                        <a href="{{ route('login') }}" class="text-sm">Sudah punya akun? Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection