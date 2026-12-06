@extends('layouts.admin')

@section('title', 'Kelola Galeri - Admin')

@section('content')
<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px;">
    <div>
        <h1 style="margin: 0; font-size: 22px; font-weight: 700;">Kelola Galeri Kegiatan</h1>
        <p style="margin: 4px 0 0; font-size: 13.5px; color: #64748b;">Total: {{ $galeris->count() }} foto kegiatan</p>
    </div>
    <a href="{{ route('admin.galeri.create') }}" style="padding: 9px 15px; border-radius: 10px; background: #047857; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 600;">
        + Tambah Galeri
    </a>
</div>

<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 12px 14px;">Foto</th>
                <th style="padding: 12px 14px;">Judul Kegiatan</th>
                <th style="padding: 12px 14px;">Kategori</th>
                <th style="padding: 12px 14px;">Tanggal</th>
                <th style="padding: 12px 14px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galeris as $item)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 10px 14px;">
                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul_kegiatan }}" style="width: 64px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
                    </td>
                    <td style="padding: 10px 14px; font-weight: 600;">{{ $item->judul_kegiatan }}</td>
                    <td style="padding: 10px 14px;">{{ $item->kategori }}</td>
                    <td style="padding: 10px 14px;">{{ $item->tanggal_kegiatan }}</td>
                    <td style="padding: 10px 14px;">
                        <div style="display: flex; gap: 6px;">
                            <a href="{{ route('admin.galeri.edit', $item->id) }}" style="padding: 5px 10px; border-radius: 7px; background: #fef3c7; color: #92400e; text-decoration: none; font-size: 12px; font-weight: 600;">Edit</a>
                            <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus galeri ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="padding: 5px 10px; border-radius: 7px; border: none; background: #fee2e2; color: #991b1b; font-size: 12px; font-weight: 600; cursor: pointer;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding: 20px; text-align: center; color: #64748b;">Belum ada data galeri.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection