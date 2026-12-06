@extends('layouts.admin')

@section('title', 'Dashboard Admin - Kantor Kepala Desa Gunungsindur')

@section('content')
<div style="margin-bottom: 24px;">
    <h1 style="margin: 0; font-size: 24px; font-weight: 700; color: #0f172a;">Dashboard Administrator</h1>
    <p style="margin: 6px 0 0; font-size: 14px; color: #64748b;">Ringkasan data dan pengelolaan sistem informasi Desa Gunungsindur.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 28px;">
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px;">
        <div style="font-size: 12px; font-weight: 700; color: #047857; text-transform: uppercase; letter-spacing: 0.04em;">Layanan Desa</div>
        <div style="font-size: 30px; font-weight: 800; margin-top: 6px; color: #0f172a;">{{ $summary['layanan'] }}</div>
        <a href="{{ route('admin.layanan.index') }}" style="display: inline-block; margin-top: 10px; font-size: 13px; color: #047857; font-weight: 600; text-decoration: none;">Kelola Layanan &rarr;</a>
    </div>

    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px;">
        <div style="font-size: 12px; font-weight: 700; color: #047857; text-transform: uppercase; letter-spacing: 0.04em;">Berita / Artikel</div>
        <div style="font-size: 30px; font-weight: 800; margin-top: 6px; color: #0f172a;">{{ $summary['berita'] }}</div>
        <a href="{{ route('admin.berita.index') }}" style="display: inline-block; margin-top: 10px; font-size: 13px; color: #047857; font-weight: 600; text-decoration: none;">Kelola Berita &rarr;</a>
    </div>

    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px;">
        <div style="font-size: 12px; font-weight: 700; color: #047857; text-transform: uppercase; letter-spacing: 0.04em;">Profil Desa</div>
        <div style="font-size: 20px; font-weight: 700; margin-top: 12px; margin-bottom: 4px; color: #0f172a;">Aktif</div>
        <a href="{{ route('admin.profil.index') }}" style="display: inline-block; margin-top: 10px; font-size: 13px; color: #047857; font-weight: 600; text-decoration: none;">Kelola Profil &rarr;</a>
    </div>

    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px;">
        <div style="font-size: 12px; font-weight: 700; color: #047857; text-transform: uppercase; letter-spacing: 0.04em;">Galeri Kegiatan</div>
        <div style="font-size: 30px; font-weight: 800; margin-top: 6px; color: #0f172a;">{{ $summary['galeri'] }}</div>
        <a href="{{ route('admin.galeri.index') }}" style="display: inline-block; margin-top: 10px; font-size: 13px; color: #047857; font-weight: 600; text-decoration: none;">Kelola Galeri &rarr;</a>
    </div>
</div>

<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px;">
    <h2 style="margin: 0 0 12px; font-size: 17px; font-weight: 700;">Aksi Cepat</h2>
    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
        <a href="{{ route('admin.layanan.create') }}"
           style="padding: 10px 16px; border-radius: 10px; background: #047857; color: #ffffff; text-decoration: none; font-size: 13.5px; font-weight: 600;">
            + Tambah Layanan Desa
        </a>
        <a href="{{ route('admin.berita.create') }}"
           style="padding: 10px 16px; border-radius: 10px; background: #047857; color: #ffffff; text-decoration: none; font-size: 13.5px; font-weight: 600;">
            + Tambah Berita
        </a>
        <a href="{{ route('admin.galeri.create') }}"
           style="padding: 10px 16px; border-radius: 10px; background: #047857; color: #ffffff; text-decoration: none; font-size: 13.5px; font-weight: 600;">
            + Tambah Galeri
        </a>
        <a href="{{ route('admin.layanan.export-pdf') }}"
           style="padding: 10px 16px; border-radius: 10px; background: #0f172a; color: #ffffff; text-decoration: none; font-size: 13.5px; font-weight: 600;">
            Cetak Report PDF Layanan
        </a>
    </div>
</div>
@endsection