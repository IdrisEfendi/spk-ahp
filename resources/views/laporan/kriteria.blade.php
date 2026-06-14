@extends('layouts.app')
@section('title', 'Laporan Kriteria')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Laporan Kriteria</span></li>
</ol></nav>
@endsection
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Kriteria</h1>
            <p class="text-gray-500 mt-1">Daftar seluruh kriteria yang tersedia</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('laporan.export-pdf', 'kriteria') }}" class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition font-medium"><i class="fas fa-file-pdf mr-1"></i> Export PDF</a>
            <a href="{{ route('laporan.export-excel', 'kriteria') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition font-medium"><i class="fas fa-file-excel mr-1"></i> Export Excel</a>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden p-6">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">No</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Kode</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Nama Kriteria</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Deskripsi</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-600">Bobot</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($kriterias as $k)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-800">{{ $k->kode_kriteria }}</span></td>
                        <td class="py-3 px-4 font-medium text-gray-900">{{ $k->nama_kriteria }}</td>
                        <td class="py-3 px-4 text-gray-500">{{ $k->deskripsi ?? '-' }}</td>
                        <td class="py-3 px-4 text-gray-700">{{ number_format($k->bobot, 4) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-12 text-center text-gray-400">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
