<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BeritaAdminController extends Controller
{
    public function index()
    {
        $beritas = Berita::orderByDesc('tanggal_publish')->orderByDesc('id')->get();

        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string'],
            'penulis' => ['required', 'string', 'max:100'],
            'tanggal_publish' => ['required', 'date'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'kategori.required' => 'Kategori berita wajib diisi.',
            'isi.required' => 'Isi berita wajib diisi.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'tanggal_publish.required' => 'Tanggal publish wajib diisi.',
            'gambar.required' => 'Gambar berita wajib diupload.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
        Berita::create($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(Berita $beritum)
    {
        $berita = $beritum;

        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $beritum)
    {
        $berita = $beritum;

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string'],
            'penulis' => ['required', 'string', 'max:100'],
            'tanggal_publish' => ['required', 'date'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul.required' => 'Judul berita wajib diisi.',
            'kategori.required' => 'Kategori berita wajib diisi.',
            'isi.required' => 'Isi berita wajib diisi.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'tanggal_publish.required' => 'Tanggal publish wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambarLama($berita->gambar);
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
        } else {
            $validated['gambar'] = $berita->gambar;
        }

        $berita->update($validated);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(Berita $beritum)
    {
        $this->hapusGambarLama($beritum->gambar);
        $beritum->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function simpanGambar($file): string
    {
        $folder = public_path('images/berita');
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $namaFile = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($folder, $namaFile);

        return 'images/berita/' . $namaFile;
    }

    private function hapusGambarLama(?string $path): void
    {
        if (!$path) {
            return;
        }

        $fullPath = public_path($path);
        if (
            File::exists($fullPath)
            && !str_starts_with($path, 'images/layanan/')
            && !str_starts_with($path, 'images/galeri/')
            && Berita::where('gambar', $path)->count() <= 1
        ) {
            File::delete($fullPath);
        }
    }
}