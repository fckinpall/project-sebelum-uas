<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    protected $fillable = ['nama_instansi', 'kepala_desa', 'alamat', 'jam_operasional', 'visi', 'misi', 'deskripsi_umum'];
}