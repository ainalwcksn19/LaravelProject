<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model 
{
    protected $table = 'book';
    protected $fillable = ['judul'];
    public function peminjaman() { return $this->hasMany(Peminjaman::class); }
}
