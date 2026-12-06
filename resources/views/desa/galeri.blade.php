@extends('layouts.desa')

@section('title', 'Galeri Kegiatan - Kantor Kepala Desa Gunungsindur')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 animate-fade-up">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Dokumentasi Desa</span>
        <h1 class="text-3xl font-bold text-slate-900 mt-1">Galeri Kegiatan Desa Gunungsindur</h1>
        <p class="text-slate-600 mt-2">Kumpulan foto kegiatan pemerintahan, pembangunan, dan kemasyarakatan di Desa Gunungsindur.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galeris as $item)
            <article class="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-emerald-200 hover:-translate-y-1 transition-all duration-300 flex flex-col">
                @if(!empty($item->gambar))
                    <div class="h-48 w-full overflow-hidden border-b border-slate-100 bg-slate-50">
                        <img src="{{ asset($item->gambar) }}"
                             alt="{{ $item->judul_kegiatan ?? 'Galeri Kegiatan' }}"
                             class="w-full h-full object-cover object-top transition-transform duration-300 group-hover:scale-105">
                    </div>
                @endif

                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md">
                                {{ $item->kategori ?? 'Kegiatan Desa' }}
                            </span>
                            @if(!empty($item->tanggal_kegiatan))
                                <span class="text-slate-400">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}</span>
                            @elseif(!empty($item->created_at))
                                <span class="text-slate-400">{{ $item->created_at->format('d M Y') }}</span>
                            @endif
                        </div>

                        <h2 class="mt-3 text-lg font-bold text-slate-900 leading-snug group-hover:text-emerald-800 transition-colors">
                            {{ $item->judul_kegiatan ?? 'Kegiatan Desa' }}
                        </h2>

                        @if(!empty($item->keterangan))
                            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                                {{ $item->keterangan }}
                            </p>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-6 text-center text-sm text-slate-500 shadow-sm">
                Belum ada dokumentasi galeri kegiatan yang dipublikasikan.
            </div>
        @endforelse
    </div>
</div>
@endsection