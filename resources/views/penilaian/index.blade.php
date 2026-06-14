@extends('layouts.app')
@section('title', 'Penilaian Alternatif')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Penilaian</span></li>
</ol></nav>
@endsection
@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Penilaian Alternatif</h1>
        <p class="text-gray-500 mt-1">Pilih perhitungan untuk melakukan penilaian alternatif</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">No</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Nama Perhitungan</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Tanggal</th>
                        <th class="text-center py-3 px-4 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($perhitungans as $ph)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 text-gray-500">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $ph->nama_perhitungan }}</td>
                            <td class="py-3 px-4 text-gray-500">{{ $ph->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('penilaian.show', $ph->id) }}" class="inline-flex items-center px-3 py-1.5 bg-primary-600 text-white text-sm rounded-lg hover:bg-primary-700 transition">
                                    <i class="fas fa-pen mr-1"></i> Penilaian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-12 text-center text-gray-400"><p>Belum ada data perhitungan</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($perhitungans->hasPages())<div class="px-4 py-3 border-t border-gray-200">{{ $perhitungans->links() }}</div>@endif
    </div>
</div>
@endsection
