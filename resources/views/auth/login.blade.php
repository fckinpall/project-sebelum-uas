<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Kantor Kepala Desa Gunungsindur</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #065f46 0%, #0f172a 100%); font-family: system-ui, -apple-system, sans-serif; padding: 16px;">
    <div style="width: 100%; max-width: 410px; background: #ffffff; border-radius: 18px; padding: 30px; box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28);">
        <div style="text-align: center; margin-bottom: 24px;">
            <div style="width: 48px; height: 48px; margin: 0 auto 12px; border-radius: 12px; background: #047857; color: #ffffff; font-weight: 700; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                GS
            </div>
            <h1 style="margin: 0; font-size: 21px; font-weight: 700; color: #0f172a;">Login Administrator</h1>
            <p style="margin: 6px 0 0; font-size: 13px; color: #64748b;">Kantor Kepala Desa Gunungsindur</p>
        </div>

        @if(session('error'))
            <div style="margin-bottom: 14px; padding: 10px 12px; border-radius: 10px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 13px;">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div style="margin-bottom: 14px; padding: 10px 12px; border-radius: 10px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 13px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="margin-bottom: 14px; padding: 10px 12px; border-radius: 10px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Email Admin</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', 'admin@gunungsindur.desa.id') }}"
                       required
                       style="width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Password</label>
                <input type="password"
                       name="password"
                       placeholder="Masukkan password"
                       required
                       style="width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 14px;">
            </div>

            <div>
                <p>Email : admin@gunungsindur.desa.id</p>
                <p>password : admin12345</p>
            </div>

            <button type="submit"
                    style="width: 100%; padding: 11px; border: none; border-radius: 10px; background: #047857; color: #ffffff; font-size: 14px; font-weight: 600; cursor: pointer;">
                Masuk ke Dashboard
            </button>
        </form>

        <div style="margin-top: 18px; text-align: center;">
            <a href="{{ route('beranda') }}" style="font-size: 13px; color: #047857; text-decoration: none; font-weight: 500;">
                &larr; Kembali ke Website Desa
            </a>
        </div>
    </div>
</body>
</html>