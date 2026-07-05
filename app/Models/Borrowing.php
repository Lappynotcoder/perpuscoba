<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'book_id', 
        'nama_peminjam', 
        'tgl_pinjam', 
        'tgl_kembali_rencana', 
        'status'
    ];

    public function book(){
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}