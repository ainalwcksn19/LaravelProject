<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model 
{
    protected $table = 'peminjaman';
    protected $fillable = ['anggota_id', 'book_id', 'tanggal_pinjam'];
    public function anggota() { return $this->belongsTo(Anggota::class); }
    public function book() { return $this->belongsTo(Book::class); }
}
