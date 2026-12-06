<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\LayananDesa;
use App\Models\ProfilDesa;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = [
            'layanan' => LayananDesa::count(),
            'berita' => Berita::count(),
            'profil' => ProfilDesa::count(),
            'galeri' => Galeri::count(),
        ];

        return view('admin.dashboard', compact('summary'));
    }
}