@extends('layouts.admin')

@section('title', 'Edit Profil Desa - Admin')

@section('content')
<div style="max-width: 720px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 24px;">
    <h1 style="margin: 0 0 18px; font-size: 20px; font-weight: 700;">Edit Profil Desa</h1>

    <form action="{{ route('admin.profil.update', $profil->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Nama Instansi</label>
                <input type="text" name="nama_instansi" value="{{ old('nama_instansi', $profil->nama_instansi) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Kepala Desa</label>
                <input type="text" name="kepala_desa" value="{{ old('kepala_desa', $profil->kepala_desa) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 14px;">
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $profil->alamat) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
            <div>
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Jam Operasional</label>
                <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $profil->jam_operasional) }}" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">
            </div>
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Visi</label>
            <textarea name="visi" rows="3" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">{{ old('visi', $profil->visi) }}</textarea>
        </div>

        <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Misi</label>
            <textarea name="misi" rows="3" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">{{ old('misi', $profil->misi) }}</textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px;">Deskripsi Umum</label>
            <textarea name="deskripsi_umum" rows="3" style="width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 9px;">{{ old('deskripsi_umum', $profil->deskripsi_umum) }}</textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 10px 18px; border-radius: 9px; border: none; background: #047857; color: #ffffff; font-weight: 600; cursor: pointer;">Update</button>
            <a href="{{ route('admin.profil.index') }}" style="padding: 10px 16px; border-radius: 9px; background: #e2e8f0; color: #0f172a; text-decoration: none; font-weight: 600;">Batal</a>
        </div>
    </form>
</div>
@endsection