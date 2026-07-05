@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Koleksi Buku</h3>
        <div class="card-tools">
            {{-- Tombol Tambah: Warna Primary & Ikon fas fa-plus [cite: 2, 11] --}}
            <a href="{{ route('buku.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
        </div>
    </div>
    <div class="card-body p-0"> {{-- P-0 agar tabel penuh ke pinggir card sesuai standar AdminLTE --}}
        <table class="table table-striped">
            <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>ISBN</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Sampul</th> {{-- Urutan diperbaiki --}}
                    <th style="width: 100px">Aksi</th> {{-- Aksi di paling kanan --}}
                </tr>
            </thead>
            <tbody>
                @foreach($books as $key => $b)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $b->isbn }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->penulis }}</td>
                    <td>{{ $b->stok }}</td>
                    <td>
                        {{-- Preview Media: Gunakan ikon fas fa-image jika kosong [cite: 178] --}}
                        @if($b->sampul)
                            <img src="{{ asset('storage/sampul/' . $b->sampul) }}" width="50" class="img-thumbnail">
                        @else
                            <i class="fas fa-image text-muted"></i>
                        @endif
                    </td>
                    <td>
                        {{-- Tombol Edit: Warna Primary & Ikon fas fa-edit [cite: 2, 12] --}}
                        <a href="{{ route('buku.edit', $b->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        {{-- Tombol Hapus: Warna Danger & Ikon fas fa-trash  --}}
                        <form action="{{ route('buku.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection