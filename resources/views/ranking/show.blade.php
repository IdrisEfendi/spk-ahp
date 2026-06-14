@extends('layouts.app')
@section('title', 'Ranking Akhir')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><a href="{{ route('perhitungan.index') }}" class="text-gray-500 hover:text-primary-600">Perhitungan</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Ranking</span></li>
</ol></nav>
@endsection
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Ranking Akhir</h1>
            <p class="text-gray-500 mt-1">{{ $perhitungan->nama_perhitungan }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('perhitungan.show', $perhitungan->id) }}" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition font-medium"><i class="fas fa-chart-bar mr-1"></i> Detail</a>
            <a href="{{ route('laporan.perhitungan', $perhitungan->id) }}" class="px-4 py-2 bg-purple-600 text-white text-sm rounded-lg hover:bg-purple-700 transition font-medium"><i class="fas fa-file-pdf mr-1"></i> Laporan</a>
        </div>
    </div>

    @if($isConsistent)
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-center">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3"><i class="fas fa-check-circle text-green-600"></i></div>
            <div>
                <p class="font-semibold text-green-800">Perhitungan Konsisten</p>
                <p class="text-sm text-green-600">CR = {{ number_format($cr, 4) }} ≤ 0.1</p>
            </div>
        </div>
    @else
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-center">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3"><i class="fas fa-exclamation-triangle text-red-600"></i></div>
            <div>
                <p class="font-semibold text-red-800">Perhitungan Tidak Konsisten</p>
                <p class="text-sm text-red-600">CR = {{ number_format($cr, 4) }} > 0.1, silakan revisi perbandingan kriteria.</p>
            </div>
        </div>
    @endif

    {{-- Winner Card --}}
    @if(count($rankings) > 0)
        <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium uppercase tracking-wider">Alternatif Terbaik</p>
                    <h2 class="text-3xl font-bold mt-1">{{ $rankings[0]['alternatif']->kode_alternatif }} - {{ $rankings[0]['alternatif']->nama_alternatif }}</h2>
                    <p class="text-yellow-100 mt-2">Skor: <span class="font-bold text-white text-xl">{{ number_format($rankings[0]['skor_akhir'], 4) }}</span></p>
                </div>
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-trophy text-white text-4xl"></i>
                </div>
            </div>
        </div>
    @endif

    {{-- Ranking Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-list-ol text-indigo-600 mr-2"></i>Tabel Ranking Lengkap</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-center py-3 px-4 font-semibold text-gray-600 w-20">Rank</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Alternatif</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Deskripsi</th>
                        <th class="text-center py-3 px-4 font-semibold text-gray-600">Skor</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600 w-48">Visualisasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($rankings as $rank)
                        <tr class="hover:bg-gray-50 {{ $rank['ranking'] == 1 ? 'bg-yellow-50' : '' }}">
                            <td class="py-4 px-4 text-center">
                                @if($rank['ranking'] == 1)
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-yellow-400 text-white font-bold text-lg shadow"><i class="fas fa-crown"></i></span>
                                @else
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 text-gray-600 font-bold text-lg">{{ $rank['ranking'] }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-semibold text-purple-700">{{ $rank['alternatif']->kode_alternatif }}</span>
                                <span class="text-gray-900 font-medium ml-2">{{ $rank['alternatif']->nama_alternatif }}</span>
                            </td>
                            <td class="py-4 px-4 text-gray-500">{{ $rank['alternatif']->deskripsi ?? '-' }}</td>
                            <td class="py-4 px-4 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full {{ $rank['ranking'] == 1 ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-700' }} font-bold">
                                    {{ number_format($rank['skor_akhir'], 4) }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @php
                                    $totalSkor = array_sum(array_column($rankings, 'skor_akhir'));
                                    $persentase = $totalSkor > 0 ? ($rank['skor_akhir'] / $totalSkor) * 100 : 0;
                                @endphp
                                <div class="flex items-center">
                                    <div class="flex-1 bg-gray-200 rounded-full h-3 mr-3">
                                        <div class="h-3 rounded-full {{ $rank['ranking'] == 1 ? 'bg-yellow-500' : 'bg-primary-500' }}" style="width: {{ $persentase }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-gray-600 w-12 text-right">{{ number_format($persentase, 1) }}%</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Chart --}}
    @if(count($rankings) > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4"><i class="fas fa-chart-bar text-indigo-600 mr-2"></i>Diagram Ranking</h3>
        <div style="height: 350px;">
            <canvas id="rankingChart"></canvas>
        </div>
    </div>
    @endif
</div>

@push('scripts')
@if(count($rankings) > 0)
<script>
    const ctx = document.getElementById('rankingChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_map(fn($r) => $r['alternatif']->kode_alternatif . ' - ' . $r['alternatif']->nama_alternatif, $rankings)) !!},
            datasets: [{
                label: 'Skor Akhir',
                data: {!! json_encode(array_map(fn($r) => round($r['skor_akhir'], 4), $rankings)) !!},
                backgroundColor: {!! json_encode(array_map(fn($r) => $r['ranking'] == 1 ? 'rgba(234, 179, 8, 0.8)' : 'rgba(79, 70, 229, 0.6)', $rankings)) !!},
                borderColor: {!! json_encode(array_map(fn($r) => $r['ranking'] == 1 ? 'rgb(234, 179, 8)' : 'rgb(79, 70, 229)', $rankings)) !!},
                borderWidth: 1,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }, x: { grid: { display: false } } }
        }
    });
</script>
@endif
@endpush
@endsection
