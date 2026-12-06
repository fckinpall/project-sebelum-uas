<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\LayananDesa;
use App\Models\ProfilDesa;

class LayananDesaController extends Controller
{
    public function beranda()
    {
        $unggulan = LayananDesa::take(3)->get();
        $totalLayanan = LayananDesa::count();
        $galeris = Galeri::orderByDesc('tanggal_kegiatan')->orderByDesc('id')->take(6)->get();

        return view('desa.beranda', compact('unggulan', 'totalLayanan', 'galeris'));
    }

    public function profil()
    {
        $profil = ProfilDesa::latest()->first();

        return view('desa.profil', compact('profil'));
    }

    public function index()
    {
        $layanan = LayananDesa::orderBy('kode_layanan')->get();

        return view('desa.layanan', compact('layanan'));
    }

    public function show($id)
    {
        $item = LayananDesa::findOrFail($id);

        return view('desa.layanan-detail', compact('item'));
    }

    public function berita()
    {
        $beritas = Berita::latest()->get();

        return view('desa.berita', compact('beritas'));
    }

    public function galeri()
    {
        $galeris = Galeri::orderByDesc('tanggal_kegiatan')->orderByDesc('id')->get();

        return view('desa.galeri', compact('galeris'));
    }
}