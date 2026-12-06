<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananDesa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class LayananDesaAdminController extends Controller
{
    public function index()
    {
        $layanan = LayananDesa::orderBy('kode_layanan')->get();

        return view('admin.layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_layanan' => ['required', 'string', 'max:30', 'unique:layanan_desas,kode_layanan'],
            'nama_layanan' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'persyaratan' => ['required', 'string', 'max:255'],
            'waktu_proses' => ['required', 'string', 'max:100'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kode_layanan.required' => 'Kode layanan wajib diisi.',
            'kode_layanan.unique' => 'Kode layanan sudah digunakan.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'kategori.required' => 'Kategori layanan wajib diisi.',
            'deskripsi.required' => 'Deskripsi layanan wajib diisi.',
            'persyaratan.required' => 'Persyaratan dokumen wajib diisi.',
            'waktu_proses.required' => 'Estimasi waktu proses wajib diisi.',
            'gambar.required' => 'Gambar layanan wajib diupload.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $pathGambar = $this->simpanGambar($request->file('gambar'));
        $validated['gambar'] = $pathGambar;

        LayananDesa::create($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan desa berhasil ditambahkan.');
    }

    public function edit(LayananDesa $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, LayananDesa $layanan)
    {
        $validated = $request->validate([
            'kode_layanan' => ['required', 'string', 'max:30', 'unique:layanan_desas,kode_layanan,' . $layanan->id],
            'nama_layanan' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'persyaratan' => ['required', 'string', 'max:255'],
            'waktu_proses' => ['required', 'string', 'max:100'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kode_layanan.required' => 'Kode layanan wajib diisi.',
            'kode_layanan.unique' => 'Kode layanan sudah digunakan.',
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'kategori.required' => 'Kategori layanan wajib diisi.',
            'deskripsi.required' => 'Deskripsi layanan wajib diisi.',
            'persyaratan.required' => 'Persyaratan dokumen wajib diisi.',
            'waktu_proses.required' => 'Estimasi waktu proses wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambarLama($layanan->gambar);
            $validated['gambar'] = $this->simpanGambar($request->file('gambar'));
        } else {
            $validated['gambar'] = $layanan->gambar;
        }

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan desa berhasil diperbarui.');
    }

    public function destroy(LayananDesa $layanan)
    {
        $this->hapusGambarLama($layanan->gambar);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan desa berhasil dihapus.');
    }

    public function exportPdf()
    {
        $layanan = LayananDesa::orderBy('kode_layanan')->get();

        $pdf = Pdf::loadView('admin.layanan.pdf', compact('layanan'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-layanan-desa-gunungsindur.pdf');
    }

    public function exportSinglePdf(LayananDesa $layanan)
    {
        $pdf = Pdf::loadView('admin.layanan.pdf-single', compact('layanan'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'layanan-' . Str::slug($layanan->kode_layanan ?: $layanan->nama_layanan) . '.pdf';

        return $pdf->download($namaFile);
    }

    private function simpanGambar($file): string
    {
        $folder = public_path('images/layanan');
        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $namaFile = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move($folder, $namaFile);

        return 'images/layanan/' . $namaFile;
    }

    private function hapusGambarLama(?string $path): void
    {
        if (!$path) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath) && LayananDesa::where('gambar', $path)->count() <= 1) {
            File::delete($fullPath);
        }
    }
}