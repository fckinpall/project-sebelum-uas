@extends('layouts.admin')

@section('title', 'Edit Layanan Desa - Admin')

@section('content')
<div style="max-width: 720px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px;">
    <h1 style="margin: 0 0 18px; font-size: 20px; font-weight: 700;">Edit Layanan Desa</h1>

    <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Kode Layanan</label>
                <input type="text" name="kode_layanan" value="{{ old('kode_layanan', $layanan->kode_layanan) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $layanan->kategori) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Nama Layanan</label>
            <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Deskripsi</label>
            <textarea name="deskripsi" rows="3" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Persyaratan Dokumen</label>
            <input type="text" name="persyaratan" value="{{ old('persyaratan', $layanan->persyaratan) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 20px; align-items: start;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Waktu Proses</label>
                <input type="text" name="waktu_proses" value="{{ old('waktu_proses', $layanan->waktu_proses) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>

            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Ganti Gambar (Opsional)</label>
                <label for="gambar-edit-input"
                       style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; padding: 14px 12px; border: 1.5px dashed #10b981; border-radius: 10px; background: #f0fdf4; color: #065f46; cursor: pointer; text-align: center;">
                    <span style="padding: 5px 11px; border-radius: 7px; background: #047857; color: #ffffff; font-size: 12px; font-weight: 600;">
                        Pilih Gambar Baru
                    </span>
                    <span id="gambar-edit-nama" style="font-size: 12px; color: #047857; font-weight: 500; word-break: break-all;">
                        Biarkan kosong jika tidak diganti (Max 2 MB)
                    </span>
                </label>
                <input id="gambar-edit-input" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" style="display: none;">

                <div style="margin-top: 10px; padding: 8px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; text-align: center;">
                    <div id="gambar-edit-label" style="font-size: 11px; color: #64748b; margin-bottom: 4px;">Gambar saat ini</div>
                    <img id="gambar-edit-preview" src="{{ asset($layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}" style="max-height: 96px; max-width: 100%; object-fit: contain; border-radius: 6px;">
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 18px; border-radius: 9px; border: none; background: #047857; color: #ffffff; font-weight: 600; cursor: pointer;">
                Update Data
            </button>
            <a href="{{ route('admin.layanan.index') }}" style="padding: 10px 16px; border-radius: 9px; background: #e2e8f0; color: #0f172a; text-decoration: none; font-weight: 600;">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    const inputEditGambar = document.getElementById('gambar-edit-input');
    const namaEditGambar = document.getElementById('gambar-edit-nama');
    const labelEditGambar = document.getElementById('gambar-edit-label');
    const previewEditImg = document.getElementById('gambar-edit-preview');
    const originalSrc = "{{ asset($layanan->gambar) }}";

    inputEditGambar.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) {
            namaEditGambar.textContent = 'Biarkan kosong jika tidak diganti (Max 2 MB)';
            labelEditGambar.textContent = 'Gambar saat ini';
            previewEditImg.src = originalSrc;
            return;
        }

        namaEditGambar.textContent = file.name;
        labelEditGambar.textContent = 'Preview gambar baru';
        const reader = new FileReader();
        reader.onload = function (e) {
            previewEditImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection