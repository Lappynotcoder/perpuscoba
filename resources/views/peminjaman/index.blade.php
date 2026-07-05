@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Transaksi Peminjaman</h3>
        <div class="card-tools">
            {{-- Tombol Tambah: Warna Primary & Ikon fas fa-plus sesuai standar Aksi Create [cite: 2, 11] --}}
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Peminjaman
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali (Rencana)</th>
                    <th>Status</th>
                    <th style="width: 100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $key => $p)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $p->nama_peminjam }}</td>
                    <td>{{ $p->book->judul }}</td>
                    <td>{{ date('d/m/Y', strtotime($p->tgl_pinjam)) }}</td>
                    <td>{{ date('d/m/Y', strtotime($p->tgl_kembali_rencana)) }}</td>
                    <td>
                        {{-- Badge Status: Aktif/Berlangsung (Primary) atau Selesai (Success) [cite: 2, 171] --}}
                        @if($p->status == 'Dipinjam')
                            <span class="badge badge-primary">Dipinjam</span>
                        @else
                            <span class="badge badge-success">Kembali</span>
                        @endif
                    </td>
                    <td>
                        {{-- Tombol Detail: Warna Info sesuai pedoman navigasi penjelajahan [cite: 2, 51] --}}
                        <a href="#" class="btn btn-info btn-sm">
                            <i class="fas fa-info-circle"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada transaksi aktivitas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection