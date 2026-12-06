<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GaleriAdminController extends Controller
{
    public function index()
    {
        $galeris = Galeri::orderByDesc('tanggal_kegiatan')->orderByDesc('id')->get();

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_kegiatan' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'max:100'],
            'keterangan' => ['required', 'string'],
            'tanggal_kegiatan' => ['required', 'date'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul_kegiatan.required' => 'Judul kegiatan wajib diisi.',
            'kategori.required' => 'Kategori kegiatan wajib diisi.',
            'keterangan.required' => 'Keterangan kegiatan wajib diisi.',
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'gambar.required' => 'Foto kegiatan wajib diupload.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
        Galeri::create($validated);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $validated = $request->validate([
            'judul_kegiatan' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'max:100'],
            'keterangan' => ['required', 'string'],
            'tanggal_kegiatan' => ['required', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul_kegiatan.required' => 'Judul kegiatan wajib diisi.',
            'kategori.required' => 'Kategori kegiatan wajib diisi.',
            'keterangan.required' => 'Keterangan kegiatan wajib diisi.',
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambarLama($galeri->gambar);
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
        } else {
            $validated['gambar'] = $galeri->gambar;
        }

        $galeri->update($validated);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        $this->hapusGambarLama($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function simpanGambar($file): string
    {
        $folder = public_path('images/galeri');
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $namaFile = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($folder, $namaFile);

        return 'images/galeri/' . $namaFile;
    }

    private function hapusGambarLama(?string $path): void
    {
        if (!$path) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath) && !str_starts_with($path, 'images/layanan/') && Galeri::where('gambar', $path)->count() <= 1) {
            File::delete($fullPath);
        }
    }
}