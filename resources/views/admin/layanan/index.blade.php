@extends('layouts.admin')

@section('title', 'Kelola Layanan Desa - Admin')

@section('content')
<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px;">
    <div>
        <h1 style="margin: 0; font-size: 22px; font-weight: 700;">Kelola Data Layanan Desa</h1>
        <p style="margin: 4px 0 0; font-size: 13.5px; color: #64748b;">Total: {{ $layanan->count() }} data layanan</p>
    </div>

    <div style="display: flex; flex-wrap: wrap; gap: 10px;">
        <a href="{{ route('admin.layanan.export-pdf') }}"
           style="padding: 9px 15px; border-radius: 10px; background: #1e293b; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 600;">
            Export PDF
        </a>
        <a href="{{ route('admin.layanan.create') }}"
           style="padding: 9px 15px; border-radius: 10px; background: #047857; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 600;">
            + Tambah Layanan
        </a>
    </div>
</div>

<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 12px 14px;">Gambar</th>
                <th style="padding: 12px 14px;">Kode</th>
                <th style="padding: 12px 14px;">Nama Layanan</th>
                <th style="padding: 12px 14px;">Kategori</th>
                <th style="padding: 12px 14px;">Waktu Proses</th>
                <th style="padding: 12px 14px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($layanan as $item)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 10px 14px;">
                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama_layanan }}" style="width: 56px; height: 42px; object-fit: contain; background: #f8fafc; border-radius: 6px; padding: 3px; border: 1px solid #e2e8f0;">
                    </td>
                    <td style="padding: 10px 14px; font-family: monospace; color: #475569;">{{ $item->kode_layanan }}</td>
                    <td style="padding: 10px 14px; font-weight: 600;">{{ $item->nama_layanan }}</td>
                    <td style="padding: 10px 14px;">{{ $item->kategori }}</td>
                    <td style="padding: 10px 14px;">{{ $item->waktu_proses }}</td>
                    <td style="padding: 10px 14px;">
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <a href="{{ route('admin.layanan.edit', $item->id) }}"
                               style="padding: 5px 10px; border-radius: 7px; background: #fef3c7; color: #92400e; text-decoration: none; font-size: 12px; font-weight: 600;">
                                Edit
                            </a>
                            <a href="{{ route('admin.layanan.export-single-pdf', $item->id) }}"
                               style="padding: 5px 10px; border-radius: 7px; background: #e0f2fe; color: #075985; text-decoration: none; font-size: 12px; font-weight: 600;">
                                PDF
                            </a>
                            <form action="{{ route('admin.layanan.destroy', $item->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="padding: 5px 10px; border-radius: 7px; border: none; background: #fee2e2; color: #991b1b; font-size: 12px; font-weight: 600; cursor: pointer;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #64748b;">Belum ada data layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection