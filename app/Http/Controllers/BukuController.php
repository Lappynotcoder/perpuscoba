<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BukuController extends Controller {
    public function index() {
        $books = Book::all();
        return view('buku.index', compact('books'));
    }

    public function create() {
        return view('buku.create');
    }

    public function store(Request $request) {
        try {
            $request->validate([
                'isbn'   => 'required|unique:books,isbn',
                'judul'  => 'required|string',
                'penulis'=> 'required|string',
                'stok'   => 'required|numeric|min:0',
                'sampul' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $data = $request->all();

            // Logika memindahkan file gambar
            if ($request->hasFile('sampul')) {
                $file = $request->file('sampul');
                $namaFile = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('storage/sampul'), $namaFile);
                $data['sampul'] = $namaFile;
            }

            Book::create($data);

            // Notifikasi Sukses sesuai Template UI Page 11
            return redirect()->route('buku.index')
                ->with('success', 'Success/Berhasil: Data baru telah ditambahkan ke sistem. Silakan cek untuk detail lebih lanjut.');

        } catch (\Exception $e) {
            // Notifikasi Gagal sesuai Template UI Page 11
            return back()->withInput()->withErrors(['error' => 'Failed/Gagal: Terdapat data yang tidak sesuai. ' . $e->getMessage()]);
        }
    }

    public function destroy($id) {
        try {
            $book = Book::findOrFail($id);
            $book->delete();

            return redirect()->route('buku.index')
                ->with('success', 'Success: Data buku berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed: Data tidak ditemukan atau gagal dihapus.']);
        }
    }

    public function edit($id) {
        $book = Book::findOrFail($id);
        return view('buku.edit', compact('book'));
    }

    public function update(Request $request, $id) {
        try {
            $book = Book::findOrFail($id);

            $request->validate([
                'isbn'    => 'required|unique:books,isbn,' . $id,
                'judul'   => 'required|string',
                'penulis' => 'required|string', // Pastikan penulis ada di sini
                'stok'    => 'required|numeric|min:0',
                'sampul'  => 'nullable|image|max:2048'
            ]);

            $data = $request->all();

            // Logika update gambar jika ada file baru
            if ($request->hasFile('sampul')) {
                $file = $request->file('sampul');
                $namaFile = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('storage/sampul'), $namaFile);
                $data['sampul'] = $namaFile;
            }

            $book->update($data);

            return redirect()->route('buku.index')
                ->with('success', 'Success: Perubahan data buku telah disimpan.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed: Terjadi kesalahan. ' . $e->getMessage()]);
        }
    }
}