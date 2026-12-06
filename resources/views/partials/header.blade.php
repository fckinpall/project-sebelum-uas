<header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200 transition-all duration-300">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3 group">
            <span class="w-9 h-9 rounded-lg bg-emerald-700 text-white font-bold flex items-center justify-center transition-transform duration-300 group-hover:scale-105">
                GS
            </span>
            <div>
                <p class="font-bold text-slate-900 leading-tight group-hover:text-emerald-700 transition-colors">
                    Desa Gunungsindur
                </p>
                <p class="text-xs text-slate-500">Kantor Kepala Desa</p>
            </div>
        </a>

        <nav class="flex items-center gap-1 sm:gap-2 text-sm font-medium">
            <a href="{{ route('beranda') }}"
               class="px-3 py-2 rounded-lg transition-colors duration-200 {{ request()->routeIs('beranda') ? 'bg-emerald-700 text-white' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-800' }}">
                Beranda
            </a>
            <a href="{{ route('profil') }}"
               class="px-3 py-2 rounded-lg transition-colors duration-200 {{ request()->routeIs('profil') ? 'bg-emerald-700 text-white' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-800' }}">
                Profil Desa
            </a>
            <a href="{{ route('layanan.index') }}"
               class="px-3 py-2 rounded-lg transition-colors duration-200 {{ request()->routeIs('layanan.*') ? 'bg-emerald-700 text-white' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-800' }}">
                Layanan Desa
            </a>
            <a href="{{ route('berita') }}"
               class="px-3 py-2 rounded-lg transition-colors duration-200 {{ request()->routeIs('berita') ? 'bg-emerald-700 text-white' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-800' }}">
                Berita
            </a>
            <a href="{{ route('galeri') }}"
               class="px-3 py-2 rounded-lg transition-colors duration-200 {{ request()->routeIs('galeri') ? 'bg-emerald-700 text-white' : 'text-slate-600 hover:bg-emerald-50 hover:text-emerald-800' }}">
                Galeri
            </a>
        </nav>
    </div>
</header>