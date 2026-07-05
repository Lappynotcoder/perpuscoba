<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing; // Tambahkan ini agar class Borrowing dikenali
use App\Models\Book;      // Tambahkan ini agar class Book dikenali
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * (Data Aktivitas)
     */
    public function index()
    {
        // Mengambil data aktivitas beserta relasi master data buku dan user
        $peminjaman = Borrowing::with(['book', 'user'])->latest()->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * form peminjaman
     */
    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('books'));
    }

    /**
     * transaksi peminjaman
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'book_id' => 'required|exists:books,id',
                'nama_peminjam' => 'required|string|max:255',
                'tgl_kembali_rencana' => 'required|date|after_or_equal:today',
            ]);

            // Ambil data buku dan kurang stok
            $book = Book::findOrFail($request->book_id);
            
            if ($book->stok <= 0) {
                return back()->withErrors(['error' => 'Gagal: Stok buku sudah habis.']);
            }

            // Perubahan pada aktivitas memengaruhi data master 
            $book->decrement('stok');

            // Simpan sebagai Data Aktivitas baru 
            Borrowing::create([
                'user_id'             => Auth::id(), // Petugas yang mencatat
                'book_id'             => $request->book_id,
                'nama_peminjam'       => $request->nama_peminjam,
                'tgl_pinjam'          => now(),
                'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
                'status'              => 'Dipinjam', // Status Aktif/Berlangsung 
            ]);

            DB::commit();

            // Format pesan sukses
            return redirect()->route('peminjaman.index')
                ->with('success', 'Success/Berhasil: Data baru telah ditambahkan ke sistem. Silakan cek untuk detail lebih lanjut.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Memproses pengembalian buku (Update Status Aktivitas)
     */
    public function kembalikan($id)
    {
        DB::beginTransaction();

        try {
            $borrowing = Borrowing::findOrFail($id);

            if ($borrowing->status === 'Kembali') {
                return back()->withErrors(['error' => 'Buku ini sudah dikembalikan sebelumnya.']);
            }

            // 1. Update status aktivitas menjadi Selesai/Sukses 
            $borrowing->update(['status' => 'Kembali']);

            // 2. Kembalikan stok ke Data Master 
            $borrowing->book->increment('stok');

            DB::commit();

            return redirect()->route('peminjaman.index')
                ->with('success', 'Success/Berhasil: Buku telah dikembalikan dan stok telah diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed/Gagal: Proses pengembalian dibatalkan.']);
        }
    }
}