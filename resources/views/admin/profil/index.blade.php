@extends('layouts.admin')

@section('title', 'Kelola Profil Desa - Admin')

@section('content')
<div style="margin-bottom: 20px;">
    <h1 style="margin: 0; font-size: 22px; font-weight: 700;">Kelola Profil Desa</h1>
</div>

<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                <th style="padding: 12px 14px;">Nama Instansi</th>
                <th style="padding: 12px 14px;">Kepala Desa</th>
                <th style="padding: 12px 14px;">Jam Operasional</th>
                <th style="padding: 12px 14px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($profils as $item)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 10px 14px; font-weight: 600;">{{ $item->nama_instansi }}</td>
                    <td style="padding: 10px 14px;">{{ $item->kepala_desa }}</td>
                    <td style="padding: 10px 14px;">{{ $item->jam_operasional }}</td>
                    <td style="padding: 10px 14px;">
                        <a href="{{ route('admin.profil.edit', $item->id) }}" style="display: inline-block; padding: 5px 10px; border-radius: 7px; background: #fef3c7; color: #92400e; text-decoration: none; font-size: 12px; font-weight: 600;">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding: 20px; text-align: center; color: #64748b;">Belum ada data profil desa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection