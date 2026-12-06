@extends('layouts.desa')

@section('title', 'Berita & Informasi - Kantor Kepala Desa Gunungsindur')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Kabar Desa</span>
        <h1 class="text-3xl font-bold text-slate-900 mt-1">Berita & Informasi Desa Gunungsindur</h1>
        <p class="text-slate-600 mt-2">Pengumuman dan informasi kegiatan kemasyarakatan di lingkungan desa.</p>
    </div>

    <div class="space-y-4">
        @forelse($beritas as $berita)
            @php
                $labelAtas = $berita->kategori ?? $berita->topik ?? ($berita->tanggal ?? ($berita->created_at ? $berita->created_at->format('d M Y') : 'Informasi Desa'));
                $isiBerita = $berita->isi ?? $berita->ringkasan ?? $berita->konten ?? $berita->deskripsi ?? '';
            @endphp

            <div class="bg-white rounded-xl border border-slate-200 p-6 hover:border-emerald-300 transition-colors duration-200">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-medium text-emerald-700">{{ $labelAtas }}</span>
                    @if(!empty($berita->tanggal_publish))
                        <span class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($berita->tanggal_publish)->format('d M Y') }}</span>
                    @elseif(!empty($berita->created_at))
                        <span class="text-xs text-slate-400">{{ $berita->created_at->format('d M Y') }}</span>
                    @endif
                </div>

                <h2 class="text-lg font-bold text-slate-900 mt-1">
                    {{ $berita->judul ?? $berita->nama_berita ?? 'Berita Desa' }}
                </h2>

                @if(!empty($berita->gambar))
                    <div class="mt-3 max-w-sm overflow-hidden rounded-lg border border-slate-200">
                        <img src="{{ asset($berita->gambar) }}"
                             alt="{{ $berita->judul ?? 'Berita Desa' }}"
                             class="w-full h-40 object-cover">
                    </div>
                @endif

                <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                    {{ $isiBerita }}
                </p>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-6 text-center text-sm text-slate-500">
                Belum ada berita atau informasi yang dipublikasikan.
            </div>
        @endforelse
    </div>
</div>
@endsection