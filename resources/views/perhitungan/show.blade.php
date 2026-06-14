@extends('layouts.app')
@section('title', 'Hasil Perhitungan AHP')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><a href="{{ route('perhitungan.index') }}" class="text-gray-500 hover:text-primary-600">Perhitungan</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Hasil</span></li>
</ol></nav>
@endsection
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hasil Perhitungan AHP</h1>
            <p class="text-gray-500 mt-1">{{ $perhitungan->nama_perhitungan }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('laporan.perhitungan', $perhitungan->id) }}" class="px-4 py-2 bg-purple-600 text-white text-sm rounded-lg hover:bg-purple-700 transition font-medium"><i class="fas fa-file-pdf mr-1"></i> Laporan</a>
            <a href="{{ route('ranking.show', $perhitungan->id) }}" class="px-4 py-2 bg-yellow-500 text-white text-sm rounded-lg hover:bg-yellow-600 transition font-medium"><i class="fas fa-trophy mr-1"></i> Ranking</a>
            <a href="{{ route('perhitungan.edit', $perhitungan) }}" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition font-medium"><i class="fas fa-edit mr-1"></i> Edit</a>
        </div>
    </div>

    {{-- Consistency Check --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4"><i class="fas fa-check-circle text-blue-600 mr-2"></i>Hasil Konsistensi</h3>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider">n (Kriteria)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $n }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider">Lambda Max</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($lambdaMax, 4) }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider">CI</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($ci, 4) }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 text-center">
                <p class="text-xs text-gray-500 uppercase tracking-wider">RI</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($ri, 2) }}</p>
            </div>
            <div class="rounded-lg p-4 text-center {{ $isConsistent ? 'bg-green-50' : 'bg-red-50' }}">
                <p class="text-xs uppercase tracking-wider {{ $isConsistent ? 'text-green-600' : 'text-red-600' }}">CR</p>
                <p class="text-2xl font-bold mt-1 {{ $isConsistent ? 'text-green-700' : 'text-red-700' }}">{{ number_format($cr, 4) }}</p>
            </div>
        </div>
        <div class="mt-4 p-4 rounded-lg {{ $isConsistent ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
            @if($isConsistent)
                <p class="text-green-700 font-medium"><i class="fas fa-check-circle mr-2"></i>Perbandingan konsisten (CR = {{ number_format($cr, 4) }} ≤ 0.1)</p>
            @else
                <p class="text-red-700 font-medium"><i class="fas fa-exclamation-triangle mr-2"></i>Perbandingan tidak konsisten (CR = {{ number_format($cr, 4) }} > 0.1), silakan revisi data.</p>
            @endif
        </div>
    </div>

    {{-- Matriks Perbandingan --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4"><i class="fas fa-table text-indigo-600 mr-2"></i>Matriks Perbandingan</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 px-3 border border-gray-200 text-left font-semibold text-gray-600">Kriteria</th>
                        @foreach($kriterias as $k)
                            <th class="py-2 px-3 border border-gray-200 text-center font-semibold text-gray-600">{{ $k->kode_kriteria }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriterias as $i => $k)
                        <tr>
                            <td class="py-2 px-3 border border-gray-200 font-medium bg-gray-50">{{ $k->kode_kriteria }} - {{ $k->nama_kriteria }}</td>
                            @foreach($kriterias as $j => $kj)
                                <td class="py-2 px-3 border border-gray-200 text-center {{ $i == $j ? 'bg-indigo-50 font-bold text-indigo-700' : '' }}">
                                    {{ $i == $j ? '1' : number_format($matrix[$i][$j], 4) }}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Normalisasi --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4"><i class="fas fa-divide text-purple-600 mr-2"></i>Matriks Normalisasi</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border border-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 px-3 border border-gray-200 text-left font-semibold text-gray-600">Kriteria</th>
                        @foreach($kriterias as $k)
                            <th class="py-2 px-3 border border-gray-200 text-center font-semibold text-gray-600">{{ $k->kode_kriteria }}</th>
                        @endforeach
                        <th class="py-2 px-3 border border-gray-200 text-center font-semibold text-primary-600">Bobot</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kriterias as $i => $k)
                        <tr>
                            <td class="py-2 px-3 border border-gray-200 font-medium bg-gray-50">{{ $k->kode_kriteria }} - {{ $k->nama_kriteria }}</td>
                            @foreach($kriterias as $j => $kj)
                                <td class="py-2 px-3 border border-gray-200 text-center">{{ number_format($normalized[$i][$j], 4) }}</td>
                            @endforeach
                            <td class="py-2 px-3 border border-gray-200 text-center font-bold bg-primary-50 text-primary-700">{{ number_format($priorityVector[$i], 4) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Ranking --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4"><i class="fas fa-trophy text-yellow-500 mr-2"></i>Ranking Akhir</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Ranking</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Alternatif</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Skor Akhir</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Persentase</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($rankings as $rank)
                        <tr class="hover:bg-gray-50 {{ $rank['ranking'] == 1 ? 'bg-yellow-50' : '' }}">
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $rank['ranking'] == 1 ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600' }} font-bold text-sm">
                                    {{ $rank['ranking'] }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $rank['alternatif']->kode_alternatif }} - {{ $rank['alternatif']->nama_alternatif }}</td>
                            <td class="py-3 px-4 font-semibold text-primary-600">{{ number_format($rank['skor_akhir'], 4) }}</td>
                            <td class="py-3 px-4">
                                @php
                                    $totalSkor = array_sum(array_column($rankings, 'skor_akhir'));
                                    $persentase = $totalSkor > 0 ? ($rank['skor_akhir'] / $totalSkor) * 100 : 0;
                                @endphp
                                <div class="flex items-center">
                                    <div class="w-24 bg-gray-200 rounded-full h-2.5 mr-2">
                                        <div class="bg-primary-600 h-2.5 rounded-full" style="width: {{ $persentase }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ number_format($persentase, 1) }}%</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
