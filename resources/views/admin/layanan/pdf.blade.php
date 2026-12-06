<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan Desa Gunungsindur</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        h2 { margin: 0 0 4px; font-size: 16px; }
        p { margin: 0 0 14px; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; vertical-align: top; }
        th { background: #ecfdf5; color: #065f46; font-weight: bold; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA LAYANAN ADMINISTRASI DESA GUNUNGSINDUR</h2>
    <p>Kecamatan Gunungsindur, Kabupaten Bogor | Dicetak: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 75px;">Kode</th>
                <th style="width: 150px;">Nama Layanan</th>
                <th style="width: 110px;">Kategori</th>
                <th>Persyaratan</th>
                <th style="width: 90px;">Waktu Proses</th>
            </tr>
        </thead>
        <tbody>
            @foreach($layanan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode_layanan }}</td>
                    <td>{{ $item->nama_layanan }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->persyaratan }}</td>
                    <td>{{ $item->waktu_proses }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>