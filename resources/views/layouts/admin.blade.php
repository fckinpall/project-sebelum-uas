<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Kantor Kepala Desa Gunungsindur')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .admin-nav-link {
            padding: 7px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            font-weight: 600;
        }
        .admin-nav-link.is-active {
            background: #047857;
        }
        .admin-nav-sublink {
            padding: 7px 12px;
            border-radius: 8px;
            text-decoration: none;
            color: #d1fae5;
            background: rgba(255, 255, 255, 0.06);
        }
    </style>
</head>
<body style="margin: 0; background: #f1f5f9; color: #0f172a; font-family: system-ui, -apple-system, sans-serif; min-height: 100vh; display: flex; flex-direction: column;">
    <header style="background: #064e3b; color: #ffffff; padding: 14px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.12);">
        <div style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="width: 36px; height: 36px; border-radius: 9px; background: #10b981; color: #064e3b; font-weight: 800; display: flex; align-items: center; justify-content: center;">
                    GS
                </span>
                <div>
                    <div style="font-weight: 700; font-size: 15px;">Panel Admin Desa Gunungsindur</div>
                    <div style="font-size: 12px; color: #a7f3d0;">Login sebagai: {{ session('admin_name', 'Administrator') }}</div>
                </div>
            </div>

            <nav style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 13px;">
                <a href="{{ route('admin.dashboard') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.layanan.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.layanan.*') ? 'is-active' : '' }}">
                    Layanan Desa
                </a>
                <a href="{{ route('admin.berita.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.berita.*') ? 'is-active' : '' }}">
                    Berita
                </a>
                <a href="{{ route('admin.profil.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.profil.*') ? 'is-active' : '' }}">
                    Profil Desa
                </a>
                <a href="{{ route('admin.galeri.index') }}"
                   class="admin-nav-link {{ request()->routeIs('admin.galeri.*') ? 'is-active' : '' }}">
                    Galeri
                </a>
                <a href="{{ route('beranda') }}"
                   class="admin-nav-sublink">
                    Lihat Website
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit"
                            style="padding: 7px 12px; border-radius: 8px; border: none; background: #dc2626; color: #ffffff; font-size: 13px; font-weight: 600; cursor: pointer;">
                        Logout
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main style="flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; padding: 28px 20px; box-sizing: border-box;">
        @if(session('success'))
            <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 10px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 14px; font-weight: 500;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="margin-bottom: 18px; padding: 12px 16px; border-radius: 10px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 14px;">
                <div style="font-weight: 700; margin-bottom: 4px;">Periksa kembali input form:</div>
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>