<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $fillable = ['judul_kegiatan', 'kategori', 'keterangan', 'tanggal_kegiatan', 'gambar'];
}