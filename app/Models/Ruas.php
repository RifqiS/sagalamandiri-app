<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruas extends Model
{
    //
    protected $table = 'ruas'; // Sesuaikan dengan nama tabel Anda
    protected $fillable = ['no_ruas', 'nama_ruas']; // Menambahkan no_ruas ke fillable
    
}
