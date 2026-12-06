@extends('layouts.admin')

@section('title', 'Edit Berita - Admin')

@section('content')
<div style="max-width: 720px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px;">
    <h1 style="margin: 0 0 18px; font-size: 20px; font-weight: 700;">Edit Berita</h1>

    @if($errors->any())
        <div style="margin-bottom: 16px; padding: 12px 14px; border-radius: 9px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 13px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $tanggalValue = !empty($berita->tanggal_publish)
            ? \Carbon\Carbon::parse($berita->tanggal_publish)->format('Y-m-d')
            : '';
        $urlGambarLama = !empty($berita->gambar) ? asset($berita->gambar) : '';
    @endphp

    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Judul Berita</label>
            <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 14px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $berita->kategori) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis', $berita->penulis) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Tanggal Publish</label>
                <input type="date" name="tanggal_publish" value="{{ old('tanggal_publish', $tanggalValue) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Isi Berita</label>
            <textarea name="isi" rows="5" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">{{ old('isi', $berita->isi) }}</textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Ganti Gambar (Opsional)</label>
            <label for="gambar-berita-edit-input"
                   style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; padding: 14px 12px; border: 1.5px dashed #10b981; border-radius: 10px; background: #f0fdf4; color: #065f46; cursor: pointer; text-align: center;">
                <span style="padding: 5px 11px; border-radius: 7px; background: #047857; color: #ffffff; font-size: 12px; font-weight: 600;">
                    Pilih File Gambar
                </span>
                <span id="gambar-berita-edit-nama" style="font-size: 12px; color: #047857; font-weight: 500; word-break: break-all;">
                    JPG, PNG, WEBP (Maks. 2 MB)
                </span>
            </label>
            <input id="gambar-berita-edit-input" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" style="display: none;">

            <div id="gambar-berita-edit-preview-box"
                 data-gambar-lama="{{ $urlGambarLama }}"
                 style="display: none; margin-top: 10px; padding: 8px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; text-align: center;">
                <img id="gambar-berita-edit-preview"
                     src=""
                     alt="Preview Gambar"
                     style="max-height: 110px; max-width: 100%; object-fit: contain; border-radius: 6px;">
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 18px; border-radius: 9px; border: none; background: #047857; color: #ffffff; font-weight: 600; cursor: pointer;">Update</button>
            <a href="{{ route('admin.berita.index') }}" style="padding: 10px 16px; border-radius: 9px; background: #e2e8f0; color: #0f172a; text-decoration: none; font-weight: 600;">Batal</a>
        </div>
    </form>
</div>

<script>
    const inputGambarBeritaEdit = document.getElementById('gambar-berita-edit-input');
    const namaGambarBeritaEdit = document.getElementById('gambar-berita-edit-nama');
    const previewBoxBeritaEdit = document.getElementById('gambar-berita-edit-preview-box');
    const previewImgBeritaEdit = document.getElementById('gambar-berita-edit-preview');
    const gambarLamaBeritaEdit = previewBoxBeritaEdit.dataset.gambarLama || '';

    if (gambarLamaBeritaEdit) {
        previewImgBeritaEdit.src = gambarLamaBeritaEdit;
        previewBoxBeritaEdit.style.display = 'block';
    }

    inputGambarBeritaEdit.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) {
            namaGambarBeritaEdit.textContent = 'JPG, PNG, WEBP (Maks. 2 MB)';
            if (gambarLamaBeritaEdit) {
                previewImgBeritaEdit.src = gambarLamaBeritaEdit;
                previewBoxBeritaEdit.style.display = 'block';
            } else {
                previewBoxBeritaEdit.style.display = 'none';
            }
            return;
        }

        namaGambarBeritaEdit.textContent = file.name;
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImgBeritaEdit.src = e.target.result;
            previewBoxBeritaEdit.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection