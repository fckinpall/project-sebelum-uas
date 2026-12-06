@extends('layouts.desa')

@section('title', 'Beranda - Kantor Kepala Desa Gunungsindur')

@section('content')
<section class="bg-gradient-to-br from-emerald-800 via-emerald-700 to-teal-800 text-white py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 animate-fade-up">
        <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-medium tracking-wide mb-4">
            Pelayanan Publik Desa Gunungsindur
        </span>
        <h1 class="text-3xl sm:text-5xl font-bold tracking-tight max-w-3xl leading-tight">
            Website Resmi Kantor Kepala Desa Gunungsindur
        </h1>
        <p class="mt-4 text-emerald-100 max-w-2xl text-base sm:text-lg">
            Informasi profil pemerintahan desa, layanan administrasi warga, serta kabar kegiatan terkini secara terbuka dan mudah diakses.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('layanan.index') }}"
               class="px-5 py-3 rounded-xl bg-white text-emerald-900 font-semibold shadow-sm hover:bg-emerald-50 hover:-translate-y-0.5 transition-all duration-200">
                Lihat {{ $totalLayanan }} Layanan Desa
            </a>
            <a href="{{ route('profil') }}"
               class="px-5 py-3 rounded-xl border border-white/40 text-white font-semibold hover:bg-white/10 transition-colors duration-200">
                Profil Desa
            </a>
        </div>
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 py-14">
    <div class="flex items-end justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Layanan Unggulan</h2>
            <p class="text-slate-600 text-sm mt-1">Beberapa layanan administrasi yang paling sering dibutuhkan warga.</p>
        </div>
        <a href="{{ route('layanan.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">
            Lihat semua →
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($unggulan as $item)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                <img src="{{ asset($item->gambar) }}"
                     alt="{{ $item->nama_layanan }}"
                     class="w-full h-48 object-cover object-top transition-transform duration-500 hover:scale-105">
                <div class="p-5">
                    <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md">
                        {{ $item->kategori }}
                    </span>
                    <h3 class="mt-3 font-bold text-lg text-slate-900 leading-snug">{{ $item->nama_layanan }}</h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed line-clamp-2">{{ $item->deskripsi }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="max-w-6xl mx-auto px-4 sm:px-6 pb-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Galeri Kegiatan</h2>
            <p class="text-slate-600 text-sm mt-1">Dokumentasi aktivitas dan pelayanan di Desa Gunungsindur.</p>
        </div>
    </div>

    @if(isset($galeris) && $galeris->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($galeris as $galeri)
                @php
                    $judulGaleri = $galeri->judul_kegiatan ?? $galeri->judul ?? $galeri->nama_kegiatan ?? 'Kegiatan Desa';
                    $ketGaleri = $galeri->keterangan ?? $galeri->deskripsi ?? '';
                    $tanggalGaleri = !empty($galeri->tanggal_kegiatan)
                        ? \Carbon\Carbon::parse($galeri->tanggal_kegiatan)->format('d M Y')
                        : null;
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300">
                    @if(!empty($galeri->gambar))
                        <img src="{{ asset($galeri->gambar) }}"
                             alt="{{ $judulGaleri }}"
                             class="w-full h-48 object-cover object-top transition-transform duration-500 hover:scale-105">
                    @endif
                    <div class="p-5">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            @if(!empty($galeri->kategori))
                                <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md">
                                    {{ $galeri->kategori }}
                                </span>
                            @endif
                            @if($tanggalGaleri)
                                <span class="text-xs text-slate-400">{{ $tanggalGaleri }}</span>
                            @endif
                        </div>

                        <h3 class="font-bold text-lg text-slate-900 leading-snug">{{ $judulGaleri }}</h3>

                        @if(!empty($ketGaleri))
                            <p class="mt-2 text-sm text-slate-600 leading-relaxed line-clamp-2">{{ $ketGaleri }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-sm text-slate-500">
            Belum ada dokumentasi galeri yang ditambahkan.
        </div>
    @endif
</section>
@endsection