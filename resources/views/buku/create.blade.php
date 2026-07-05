@extends('layouts.app')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tambah Master Buku</h3>
    </div>
    {{-- PENTING: Wajib ada enctype="multipart/form-data" agar bisa kirim file --}}
    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            {{-- Input ISBN --}}
            <div class="form-group">
                <label>ISBN</label>
                <input type="text" name="isbn" class="form-control" placeholder="Contoh: 978-602-..." required>
            </div>

            {{-- Input Judul --}}
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control" required>
            </div>

            {{-- Input Stok --}}
            <div class="form-group">
                <label>Stok Buku</label>
                <input type="number" name="stok" class="form-control" required>
            </div>

            {{-- Bagian Input Gambar --}}
            <div class="form-group">
                <label for="sampul">Sampul Buku</label>
                <div class="input-group">
                    <div class="custom-file">
                        {{-- Tambahkan id dan onchange di sini --}}
                        <input type="file" name="sampul" class="custom-file-input" id="sampulInput" onchange="previewImage()" accept="image/*">
                        <label class="custom-file-label" for="sampulInput">Pilih file gambar...</label>
                    </div>
                </div>
                
                {{-- Wadah Preview Gambar --}}
                <div class="mt-3">
                    <img id="imgPreview" src="#" alt="Preview Sampul" class="img-thumbnail" style="display: none; max-height: 200px;">
                </div>
                
                <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB.</small>
            </div>

        <div class="card-footer">
            {{-- Tombol Simpan: Warna Success (Hijau)  --}}
            <button type="submit" class="btn btn-success">
                Simpan Perubahan
            </button>
            
            {{-- Tombol Kembali: Ikon fas fa-reply [cite: 15, 20] --}}
            <a href="{{ route('buku.index') }}" class="btn btn-default">
                <i class="fas fa-reply"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection

<script>
    function previewImage() {
        const input = document.querySelector('#sampulInput');
        const imgPreview = document.querySelector('#imgPreview');
        const label = document.querySelector('.custom-file-label');

        // Menampilkan nama file pada label input
        label.textContent = input.files[0].name;

        // Logika membaca file gambar
        const fileReader = new FileReader();
        fileReader.readAsDataURL(input.files[0]);

        fileReader.onload = function(e) {
            imgPreview.style.display = 'block';
            imgPreview.src = e.target.result;
        }
    }
</script>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif