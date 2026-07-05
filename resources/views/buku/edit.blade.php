@extends('layouts.app')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Edit Master Buku</h3>
    </div>
    {{-- Gunakan method PUT untuk proses update --}}
    <form action="{{ route('buku.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" value="{{ $book->isbn }}" required>
            </div>
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" class="form-control" value="{{ $book->judul }}" required>
            </div>
            <div class="form-group">
                <label>Stok Buku</label>
                <input type="number" name="stok" class="form-control" value="{{ $book->stok }}" required>
            </div>
        </div>
        <div class="card-footer">
            {{-- Tombol Simpan Perubahan: Warna Success --}}
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            
            {{-- Tombol Kembali: Ikon fas fa-reply --}}
            <a href="{{ route('buku.index') }}" class="btn btn-default">
                <i class="fas fa-reply"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection