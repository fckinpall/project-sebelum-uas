@extends('layouts.desa')

@section('title', 'Profil Desa - Kantor Kepala Desa Gunungsindur')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-12 animate-fade-up">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm">
        <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Profil Pemerintahan</span>
        <h1 class="text-3xl font-bold text-slate-900 mt-2">
            {{ $profil->nama_instansi ?? 'Kantor Kepala Desa Gunungsindur' }}
        </h1>
        <p class="mt-4 text-slate-600 leading-relaxed">
            {{ $profil->deskripsi_umum ?? $profil->deskripsi ?? 'Kantor Kepala Desa Gunungsindur berperan sebagai pusat pelayanan administrasi, pemberdayaan masyarakat, serta koordinasi pembangunan wilayah tingkat desa di Kecamatan Gunungsindur, Kabupaten Bogor.' }}
        </p>

        <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-700">
            @if(!empty($profil?->kepala_desa))
                <p class="font-medium">
                    Kepala Desa: <span class="font-semibold text-slate-900">{{ $profil->kepala_desa }}</span>
                </p>
            @endif

            @if(!empty($profil?->alamat))
                <p class="font-medium">
                    Alamat: <span class="font-semibold text-slate-900">{{ $profil->alamat }}</span>
                </p>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200">
                <h2 class="font-bold text-slate-900">Visi Pelayanan</h2>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    {{ $profil->visi ?? 'Mewujudkan tata kelola pemerintahan desa yang tertib, responsif, transparan, dan ramah pelayanan bagi seluruh warga.' }}
                </p>
            </div>

            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200">
                <h2 class="font-bold text-slate-900">Misi Pelayanan</h2>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    {{ $profil->misi ?? 'Meningkatkan mutu pelayanan administrasi kependudukan, pemberdayaan ekonomi masyarakat, serta pembangunan infrastruktur desa.' }}
                </p>
            </div>

            <div class="p-5 rounded-xl bg-slate-50 border border-slate-200 md:col-span-2">
                <h2 class="font-bold text-slate-900">Jam Operasional</h2>
                <p class="mt-2 text-sm text-slate-600">
                    {{ $profil->jam_operasional ?? 'Senin - Jumat: 08.00 - 16.00 WIB.' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection