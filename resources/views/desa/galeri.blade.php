@extends('layouts.desa')

@section('title', 'Galeri Kegiatan - Kantor Kepala Desa Gunungsindur')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Dokumentasi Desa</span>
        <h1 class="text-3xl font-bold text-slate-900 mt-1">Galeri Kegiatan Desa Gunungsindur</h1>
        <p class="text-slate-600 mt-2">Kumpulan foto kegiatan pemerintahan, pembangunan, dan kemasyarakatan di Desa Gunungsindur.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($galeris as $item)
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:border-emerald-300 transition-colors duration-200 flex flex-col">
                @if(!empty($item->gambar))
                    <div class="h-48 w-full overflow-hidden border-b border-slate-200 bg-slate-100">
                        <img src="{{ asset($item->gambar) }}"
                             alt="{{ $item->judul_kegiatan ?? 'Galeri Kegiatan' }}"
                             class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between gap-2 text-xs">
                        <span class="font-medium text-emerald-700">{{ $item->kategori ?? 'Kegiatan Desa' }}</span>
                        @if(!empty($item->tanggal_kegiatan))
                            <span class="text-slate-400">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d M Y') }}</span>
                        @elseif(!empty($item->created_at))
                            <span class="text-slate-400">{{ $item->created_at->format('d M Y') }}</span>
                        @endif
                    </div>

                    <h2 class="text-base font-bold text-slate-900 mt-1.5">
                        {{ $item->judul_kegiatan ?? 'Kegiatan Desa' }}
                    </h2>

                    @if(!empty($item->keterangan))
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                            {{ $item->keterangan }}
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-6 text-center text-sm text-slate-500">
                Belum ada dokumentasi galeri kegiatan yang dipublikasikan.
            </div>
        @endforelse
    </div>
</div>
@endsection