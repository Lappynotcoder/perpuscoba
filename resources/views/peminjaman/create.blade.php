@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Alert untuk menampilkan error spesifik --}}
    @if($errors->has('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-ban"></i> Failed!</h5>
            {{ $errors->first('error') }}
        </div>
    @endif
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tambah Transaksi Peminjaman</h3>
    </div>
    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label>Pilih Buku (Data Master)</label>
                <select name="book_id" class="form-control" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}">{{ $book->judul }} (Stok: {{ $book->stok }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Nama Peminjam</label>
                <input type="text" name="nama_peminjam" class="form-control" placeholder="Nama lengkap mahasiswa/dosen" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kembali (Rencana)</label>
                <input type="date" name="tgl_kembali_rencana" class="form-control" required>
            </div>
        </div>
        <div class="card-footer">
            {{-- Tombol Simpan: Warna Success (Hijau) sesuai Halaman 1 --}}
            <button type="submit" class="btn btn-success">
                Simpan Transaksi
            </button>
            
            {{-- Tombol Kembali: Ikon fas fa-reply sesuai Halaman 3 --}}
            <a href="{{ route('peminjaman.index') }}" class="btn btn-default">
                <i class="fas fa-reply"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection