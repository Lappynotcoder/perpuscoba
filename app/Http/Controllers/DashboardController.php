<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book; 
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // 1. Menghitung total data master buku
            $totalBuku = Book::count();

            // 2. Menghitung data aktivitas peminjaman yang sedang aktif (belum kembali)
            // Pastikan nama variabel di sini sama dengan yang ada di compact()
            $peminjamanAktif = Borrowing::where('status', 'Dipinjam')->count();
            
            // 3. Mengirimkan variabel ke view dashboard
            return view('dashboard', compact('totalBuku', 'peminjamanAktif'));
            
        } catch (\Exception $e) {
            // Jika terjadi error (misal tabel belum migrate), tampilkan angka 0 agar web tidak crash
            return view('dashboard', ['totalBuku' => 0, 'peminjamanAktif' => 0]);
        }
    }
}