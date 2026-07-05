@extends('layouts.app')

@section('content')
<div class="row">
    {{-- KPI Card: Total Buku --}}
    <div class="col-lg-3 col-6">
        {{-- Warna Info (Biru Muda) digunakan untuk status penjelajahan/informasi [cite: 2] --}}
        <div class="small-box bg-info shadow">
            <div class="inner">
                <h3>{{ $totalBuku }}</h3>
                <p>Total Buku Terdata</p>
            </div>
            <div class="icon">
                {{-- Gunakan ikon fas fa-book untuk kategori Master Data Buku [cite: 5] --}}
                <i class="fas fa-book"></i>
            </div>
            {{-- Tombol Detail/Jelajah sesuai pedoman halaman 5 [cite: 51] --}}
            <a href="{{ route('buku.index') }}" class="small-box-footer">
                Lihat Daftar Buku <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    {{-- Contoh KPI Card kedua (Akan berfungsi setelah fitur peminjaman dibuat) --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success shadow">
            <div class="inner">
                <h3>{{ $peminjamanAktif }}</h3>
                <p>Peminjaman Aktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <a href="{{ route('peminjaman.index') }}" class="small-box-footer">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>
@endsection