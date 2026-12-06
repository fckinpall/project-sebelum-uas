<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Layanan - {{ $layanan->nama_layanan }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #0f172a;
            margin: 28px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #064e3b;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 16px;
            color: #064e3b;
            text-transform: uppercase;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #475569;
        }
        .title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 14px;
            color: #047857;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 9px 12px;
            text-align: left;
            vertical-align: top;
        }
        th {
            width: 28%;
            background: #f1f5f9;
            color: #1e293b;
            font-weight: bold;
        }
        .img-box {
            margin-top: 16px;
        }
        .img-box img {
            max-height: 140px;
            border: 1px solid #cbd5e1;
            padding: 4px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Pemerintah Kabupaten Bogor</h2>
        <h2>Kantor Kepala Desa Gunungsindur</h2>
        <p>Kecamatan Gunungsindur, Kabupaten Bogor, Jawa Barat</p>
    </div>

    <div class="title">RINCIAN LAYANAN DESA</div>

    <table>
        <tr>
            <th>Kode Layanan</th>
            <td>{{ $layanan->kode_layanan }}</td>
        </tr>
        <tr>
            <th>Nama Layanan</th>
            <td><strong>{{ $layanan->nama_layanan }}</strong></td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>{{ $layanan->kategori }}</td>
        </tr>
        <tr>
            <th>Waktu Proses</th>
            <td>{{ $layanan->waktu_proses }}</td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td>{{ $layanan->deskripsi }}</td>
        </tr>
        <tr>
            <th>Persyaratan Dokumen</th>
            <td>{{ $layanan->persyaratan }}</td>
        </tr>
    </table>

    @if($layanan->gambar && file_exists(public_path($layanan->gambar)))
        <div class="img-box">
            <div style="font-size: 11px; color: #475569; margin-bottom: 6px;">Lampiran Gambar / Ikon:</div>
            <img src="{{ public_path($layanan->gambar) }}" alt="{{ $layanan->nama_layanan }}">
        </div>
    @endif
</body>
</html>