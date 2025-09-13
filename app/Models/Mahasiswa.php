<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    //Nama tabel(oposional, default="mahasiswas"->jamak)
    protected $table = 'mahasiswa';

    //Kolom yang bisa di isi mass-assignment
    protected $fillable = [
        'nama',
        'nim',
    ];
}
