@extends('layouts.app')
@section('title', 'Laporan Perhitungan')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Laporan Perhitungan</span></li>
</ol></nav>
@endsection
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Perhitungan AHP</h1>
            <p class="text-gray-500 mt-1">{{ $perhitungan->nama_perhitungan }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('laporan.export-pdf', ['perhitungan', $perhitungan->id]) }}" class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition font-medium"><i class="fas fa-file-pdf mr-1"></i> Export PDF</a>
            <a href="{{ route('laporan.export-excel', ['perhitungan', $perhitungan->id]) }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition font-medium"><i class="fas fa-file-excel mr-1"></i> Export Excel</a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Perhitungan</h3>
        <dl class="grid grid-cols-2 gap-4">
            <div><dt class="text-sm text-gray-500">Nama Perhitungan</dt><dd class="font-medium text-gray-900">{{ $perhitungan->nama_perhitungan }}</dd></div>
            <div><dt class="text-sm text-gray-500">Dibuat Oleh</dt><dd class="font-medium text-gray-900">{{ $perhitungan->user->name ?? '-' }}</dd></div>
            <div><dt class="text-sm text-gray-500">Tanggal</dt><dd class="font-medium text-gray-900">{{ $perhitungan->created_at->format('d M Y H:i') }}</dd></div>
            <div><dt class="text-sm text-gray-500">Status Konsistensi</dt><dd><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $isConsistent ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $isConsistent ? 'Konsisten' : 'Tidak Konsisten' }}</span></dd></div>
        </dl>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Matriks Perbandingan</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm border border-gray-200">
                <thead class="bg-gray-50"><tr><th class="py-2 px-3 border border-gray-200 text-left font-semibold text-gray-600">Kriteria</th>
                    @foreach($kriterias as $k)<th class="py-2 px-3 border border-gray-200 text-center font-semibold text-gray-600">{{ $k->kode_kriteria }}</th>@endforeach
                </tr></thead>
                <tbody>
                    @foreach($kriterias as $i => $k)
                        <tr><td class="py-2 px-3 border border-gray-200 font-medium bg-gray-50">{{ $k->kode_kriteria }}</td>
                            @foreach($kriterias as $j => $kj)
                                <td class="py-2 px-3 border border-gray-200 text-center {{ $i == $j ? 'bg-indigo-50' : '' }}">{{ $i == $j ? '1' : number_format($matrix[$i][$j], 4) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Hasil Perhitungan</h3>
        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
            <div class="bg-gray-50 rounded-lg p-3"><dt class="text-xs text-gray-500">Lambda Max</dt><dd class="font-bold text-gray-900">{{ number_format($lambdaMax, 4) }}</dd></div>
            <div class="bg-gray-50 rounded-lg p-3"><dt class="text-xs text-gray-500">CI</dt><dd class="font-bold text-gray-900">{{ number_format($ci, 4) }}</dd></div>
            <div class="bg-gray-50 rounded-lg p-3"><dt class="text-xs text-gray-500">RI</dt><dd class="font-bold text-gray-900">{{ number_format($ri, 2) }}</dd></div>
            <div class="bg-gray-50 rounded-lg p-3"><dt class="text-xs text-gray-500">CR</dt><dd class="font-bold {{ $isConsistent ? 'text-green-600' : 'text-red-600' }}">{{ number_format($cr, 4) }}</dd></div>
        </dl>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Ranking Akhir</h3>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200"><tr>
                <th class="text-left py-3 px-4 font-semibold text-gray-600">Rank</th>
                <th class="text-left py-3 px-4 font-semibold text-gray-600">Alternatif</th>
                <th class="text-center py-3 px-4 font-semibold text-gray-600">Skor</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($rankings as $r)
                    <tr class="{{ $r['ranking'] == 1 ? 'bg-yellow-50' : '' }}">
                        <td class="py-3 px-4 font-bold">{{ $r['ranking'] }}</td>
                        <td class="py-3 px-4 font-medium text-gray-900">{{ $r['alternatif']->kode_alternatif }} - {{ $r['alternatif']->nama_alternatif }}</td>
                        <td class="py-3 px-4 text-center font-bold text-primary-600">{{ number_format($r['skor_akhir'], 4) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
