<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perhitungan - SPK AHP</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        h1 { font-size: 18px; color: #4f46e5; border-bottom: 2px solid #4f46e5; padding-bottom: 8px; }
        h2 { font-size: 14px; color: #4f46e5; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: center; }
        th { background-color: #4f46e5; color: white; font-weight: bold; }
        .info-table th { text-align: left; background-color: #f3f4f6; color: #333; width: 30%; }
        .info-table td { text-align: left; }
        .consistent { color: #16a34a; font-weight: bold; }
        .inconsistent { color: #dc2626; font-weight: bold; }
        .rank-1 { background-color: #fef9c3; }
        .footer { margin-top: 20px; text-align: center; font-size: 9px; color: #999; }
    </style>
</head>
<body>
    <h1>Laporan Perhitungan AHP</h1>
    <p><strong>{{ $perhitungan->nama_perhitungan }}</strong></p>
    <p>Dibuat oleh: {{ $perhitungan->user->name ?? '-' }} | {{ $perhitungan->created_at->format('d M Y H:i') }}</p>

    <h2>1. Informasi Perhitungan</h2>
    <table class="info-table">
        <tr><th>Jumlah Kriteria (n)</th><td>{{ $n }}</td></tr>
        <tr><th>Lambda Max</th><td>{{ number_format($lambdaMax, 4) }}</td></tr>
        <tr><th>Consistency Index (CI)</th><td>{{ number_format($ci, 4) }}</td></tr>
        <tr><th>Random Index (RI)</th><td>{{ number_format($ri, 2) }}</td></tr>
        <tr><th>Consistency Ratio (CR)</th><td class="{{ $isConsistent ? 'consistent' : 'inconsistent' }}">{{ number_format($cr, 4) }}</td></tr>
        <tr><th>Status</th><td class="{{ $isConsistent ? 'consistent' : 'inconsistent' }}">{{ $isConsistent ? 'Konsisten (CR <= 0.1)' : 'Tidak Konsisten (CR > 0.1)' }}</td></tr>
    </table>

    <h2>2. Matriks Perbandingan</h2>
    <table>
        <thead>
            <tr><th>Kriteria</th>@foreach($kriterias as $k)<th>{{ $k->kode_kriteria }}</th>@endforeach</tr>
        </thead>
        <tbody>
            @foreach($kriterias as $i => $k)
                <tr>
                    <td style="text-align:left;font-weight:bold;">{{ $k->kode_kriteria }}</td>
                    @foreach($kriterias as $j => $kj)
                        <td style="{{ $i == $j ? 'background-color:#e0e7ff;font-weight:bold;' : '' }}">{{ $i == $j ? '1' : number_format($matrix[$i][$j], 4) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>3. Matriks Normalisasi & Priority Vector</h2>
    <table>
        <thead>
            <tr><th>Kriteria</th>@foreach($kriterias as $k)<th>{{ $k->kode_kriteria }}</th>@endforeach><th style="background-color:#16a34a;">Bobot</th></tr>
        </thead>
        <tbody>
            @foreach($kriterias as $i => $k)
                <tr>
                    <td style="text-align:left;font-weight:bold;">{{ $k->kode_kriteria }}</td>
                    @foreach($kriterias as $j => $kj)
                        <td>{{ number_format($normalized[$i][$j], 4) }}</td>
                    @endforeach
                    <td style="background-color:#f0fdf4;font-weight:bold;">{{ number_format($priorityVector[$i], 4) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>4. Ranking Akhir</h2>
    <table>
        <thead>
            <tr><th style="width:60px;">Rank</th><th>Kode</th><th>Nama Alternatif</th><th>Skor Akhir</th></tr>
        </thead>
        <tbody>
            @foreach($rankings as $r)
                <tr class="{{ $r['ranking'] == 1 ? 'rank-1' : '' }}">
                    <td style="font-weight:bold;">{{ $r['ranking'] }}</td>
                    <td>{{ $r['alternatif']->kode_alternatif }}</td>
                    <td style="text-align:left;">{{ $r['alternatif']->nama_alternatif }}</td>
                    <td style="font-weight:bold;">{{ number_format($r['skor_akhir'], 4) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>SPK AHP - Sistem Pendukung Keputusan Metode AHP | {{ date('Y') }}</p>
    </div>
</body>
</html>
