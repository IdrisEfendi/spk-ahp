@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    </ol>
</nav>
@endsection

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-500 mt-1">Selamat datang di Sistem Pendukung Keputusan Metode AHP</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Kriteria</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalKriteria }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-list-check text-indigo-600 text-xl"></i>
                </div>
            </div>
            <a href="{{ route('kriteria.index') }}" class="mt-4 text-sm text-indigo-600 hover:text-indigo-800 font-medium inline-flex items-center">
                Lihat detail <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Alternatif</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalAlternatif }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-boxes-stacked text-purple-600 text-xl"></i>
                </div>
            </div>
            <a href="{{ route('alternatif.index') }}" class="mt-4 text-sm text-purple-600 hover:text-purple-800 font-medium inline-flex items-center">
                Lihat detail <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Perhitungan</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalPerhitungan }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calculator text-blue-600 text-xl"></i>
                </div>
            </div>
            <a href="{{ route('perhitungan.index') }}" class="mt-4 text-sm text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                Lihat detail <i class="fas fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Ranking Terbaik</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1 truncate">
                        {{ $bestRanking ? $bestRanking->alternatif->kode_alternatif : '-' }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-trophy text-yellow-600 text-xl"></i>
                </div>
            </div>
            @if($bestRanking)
                <p class="mt-4 text-sm text-gray-500">
                    Skor: <span class="font-semibold text-yellow-600">{{ number_format($bestRanking->skor_akhir, 4) }}</span>
                </p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Chart --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-chart-bar text-indigo-600 mr-2"></i>Grafik Ranking
            </h3>
            @if(count($chartData) > 0)
                <div style="height: 300px;">
                    <canvas id="rankingChart"></canvas>
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                    <i class="fas fa-chart-bar text-4xl mb-3"></i>
                    <p>Belum ada data ranking</p>
                </div>
            @endif
        </div>

        {{-- Recent Activity --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-clock text-blue-600 mr-2"></i>Aktivitas Terbaru
            </h3>
            <div class="space-y-4">
                @forelse($recentPerhitungan as $ph)
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-calculator text-indigo-600 text-xs"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('perhitungan.show', $ph) }}" class="text-sm font-medium text-gray-900 hover:text-indigo-600 truncate block">
                                {{ $ph->nama_perhitungan }}
                            </a>
                            <p class="text-xs text-gray-500">{{ $ph->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-gray-400">
                        <i class="fas fa-inbox text-3xl mb-2"></i>
                        <p class="text-sm">Belum ada perhitungan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Latest Rankings --}}
    @if($latestRanking->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-trophy text-yellow-500 mr-2"></i>Ranking Terbaru
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Ranking</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Alternatif</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Perhitungan</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Skor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($latestRanking as $rank)
                        <tr class="border-b border-gray-50 hover:bg-gray-50">
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $rank->ranking == 1 ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }} font-bold text-sm">
                                    {{ $rank->ranking }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $rank->alternatif->nama_alternatif ?? '-' }}</td>
                            <td class="py-3 px-4 text-gray-500">{{ $rank->perhitungan->nama_perhitungan ?? '-' }}</td>
                            <td class="py-3 px-4 font-semibold text-primary-600">{{ number_format($rank->skor_akhir, 4) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

@push('scripts')
@if(count($chartData) > 0)
<script>
    const ctx = document.getElementById('rankingChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($chartData, 'label')) !!},
            datasets: [{
                label: 'Skor',
                data: {!! json_encode(array_column($chartData, 'score')) !!},
                backgroundColor: [
                    'rgba(79, 70, 229, 0.8)',
                    'rgba(99, 102, 241, 0.6)',
                    'rgba(129, 140, 248, 0.5)',
                    'rgba(165, 180, 252, 0.4)',
                    'rgba(199, 210, 254, 0.3)',
                ],
                borderColor: [
                    'rgb(79, 70, 229)',
                    'rgb(99, 102, 241)',
                    'rgb(129, 140, 248)',
                    'rgb(165, 180, 252)',
                    'rgb(199, 210, 254)',
                ],
                borderWidth: 1,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' },
                },
                x: {
                    grid: { display: false },
                }
            }
        }
    });
</script>
@endif
@endpush
@endsection
