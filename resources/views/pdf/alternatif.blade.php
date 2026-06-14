<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Alternatif - SPK AHP</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; color: #4f46e5; border-bottom: 2px solid #4f46e5; padding-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4f46e5; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <h1>Laporan Data Alternatif</h1>
    <p>Sistem Pendukung Keputusan Metode AHP</p>
    <p>Tanggal Cetak: {{ now()->format('d M Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Alternatif</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alternatifs as $a)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $a->kode_alternatif }}</td>
                    <td>{{ $a->nama_alternatif }}</td>
                    <td>{{ $a->deskripsi ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>SPK AHP - Sistem Pendukung Keputusan Metode AHP | {{ date('Y') }}</p>
    </div>
</body>
</html>
