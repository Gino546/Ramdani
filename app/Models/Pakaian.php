<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pakaian extends Model
{
    use HasFactory;
    
    // Nama tabel yang digunakan
    protected $table = 'pakaian'; 
    
    // Kolom-kolom yang diperbolehkan diisi (mass assignment)
    protected $fillable = [
        'nama_pakaian', 
        'slug', 
        'jenis', 
        'harga', 
        'deskripsi', 
        'gambar'
    ];
}