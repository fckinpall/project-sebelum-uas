@extends('layouts.admin')

@section('title', 'Tambah Galeri - Admin')

@section('content')
<div style="max-width: 720px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px;">
    <h1 style="margin: 0 0 18px; font-size: 20px; font-weight: 700;">Tambah Galeri Kegiatan</h1>

    @if($errors->any())
        <div style="margin-bottom: 16px; padding: 12px 14px; border-radius: 9px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 13px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Judul Kegiatan</label>
            <input type="text" name="judul_kegiatan" value="{{ old('judul_kegiatan') }}" placeholder="Contoh: Kerja Bakti Bersih Desa" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Sosial / Pembangunan" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Tanggal Kegiatan</label>
                <input type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', date('Y-m-d')) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Keterangan</label>
            <textarea name="keterangan" rows="4" placeholder="Tuliskan keterangan kegiatan..." style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">{{ old('keterangan') }}</textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Upload Foto Kegiatan</label>
            <label for="gambar-galeri-input"
                   style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; padding: 14px 12px; border: 1.5px dashed #10b981; border-radius: 10px; background: #f0fdf4; color: #065f46; cursor: pointer; text-align: center;">
                <span style="padding: 5px 11px; border-radius: 7px; background: #047857; color: #ffffff; font-size: 12px; font-weight: 600;">
                    Pilih File Gambar
                </span>
                <span id="gambar-galeri-nama" style="font-size: 12px; color: #047857; font-weight: 500; word-break: break-all;">
                    JPG, PNG, WEBP (Maks. 2 MB)
                </span>
            </label>
            <input id="gambar-galeri-input" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" style="display: none;">

            <div id="gambar-galeri-preview-box" style="display: none; margin-top: 10px; padding: 8px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; text-align: center;">
                <img id="gambar-galeri-preview" src="#" alt="Preview Gambar" style="max-height: 120px; max-width: 100%; object-fit: contain; border-radius: 6px;">
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 18px; border-radius: 9px; border: none; background: #047857; color: #ffffff; font-weight: 600; cursor: pointer;">
                Simpan Data
            </button>
            <a href="{{ route('admin.galeri.index') }}" style="padding: 10px 16px; border-radius: 9px; background: #e2e8f0; color: #0f172a; text-decoration: none; font-weight: 600;">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    const inputGambarGaleri = document.getElementById('gambar-galeri-input');
    const namaGambarGaleri = document.getElementById('gambar-galeri-nama');
    const previewBoxGaleri = document.getElementById('gambar-galeri-preview-box');
    const previewImgGaleri = document.getElementById('gambar-galeri-preview');

    inputGambarGaleri.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) {
            namaGambarGaleri.textContent = 'JPG, PNG, WEBP (Maks. 2 MB)';
            previewBoxGaleri.style.display = 'none';
            return;
        }

        namaGambarGaleri.textContent = file.name;
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImgGaleri.src = e.target.result;
            previewBoxGaleri.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection