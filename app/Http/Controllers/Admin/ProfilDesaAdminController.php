<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;

class ProfilDesaAdminController extends Controller
{
    public function index()
    {
        $profils = ProfilDesa::orderBy('id')->get();

        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_instansi' => ['required', 'string', 'max:150'],
            'kepala_desa' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:255'],
            'jam_operasional' => ['required', 'string', 'max:150'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'deskripsi_umum' => ['required', 'string'],
        ], [
            'nama_instansi.required' => 'Nama instansi wajib diisi.',
            'kepala_desa.required' => 'Nama kepala desa wajib diisi.',
            'alamat.required' => 'Alamat kantor desa wajib diisi.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'visi.required' => 'Visi desa wajib diisi.',
            'misi.required' => 'Misi desa wajib diisi.',
            'deskripsi_umum.required' => 'Deskripsi umum wajib diisi.',
        ]);

        ProfilDesa::create($validated);

        return redirect()->route('admin.profil.index')->with('success', 'Data profil desa berhasil ditambahkan.');
    }

    public function edit(ProfilDesa $profil)
    {
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, ProfilDesa $profil)
    {
        $validated = $request->validate([
            'nama_instansi' => ['required', 'string', 'max:150'],
            'kepala_desa' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:255'],
            'jam_operasional' => ['required', 'string', 'max:150'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'deskripsi_umum' => ['required', 'string'],
        ], [
            'nama_instansi.required' => 'Nama instansi wajib diisi.',
            'kepala_desa.required' => 'Nama kepala desa wajib diisi.',
            'alamat.required' => 'Alamat kantor desa wajib diisi.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'visi.required' => 'Visi desa wajib diisi.',
            'misi.required' => 'Misi desa wajib diisi.',
            'deskripsi_umum.required' => 'Deskripsi umum wajib diisi.',
        ]);

        $profil->update($validated);

        return redirect()->route('admin.profil.index')->with('success', 'Data profil desa berhasil diperbarui.');
    }

    public function destroy(ProfilDesa $profil)
    {
        $profil->delete();

        return redirect()->route('admin.profil.index')->with('success', 'Data profil desa berhasil dihapus.');
    }
}