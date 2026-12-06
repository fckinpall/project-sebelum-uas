<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananDesa extends Model
{
    use HasFactory;

    protected $table = 'layanan_desas';

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'kategori',
        'deskripsi',
        'persyaratan',
        'waktu_proses',
        'gambar',
    ];
}