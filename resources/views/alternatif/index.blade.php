@extends('layouts.app')
@section('title', 'Data Alternatif')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Alternatif</span></li>
</ol></nav>
@endsection
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Alternatif</h1>
            <p class="text-gray-500 mt-1">Kelola data alternatif untuk perhitungan AHP</p>
        </div>
        <a href="{{ route('alternatif.create') }}" class="inline-flex items-center px-4 py-2.5 bg-primary-600 text-white text-sm font-semibold rounded-lg hover:bg-primary-700 transition shadow-sm">
            <i class="fas fa-plus mr-2"></i> Tambah Alternatif
        </a>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form action="{{ route('alternatif.index') }}" method="GET">
            <div class="flex gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari alternatif..."
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
                <button type="submit" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium"><i class="fas fa-search mr-1"></i> Cari</button>
                @if($search)<a href="{{ route('alternatif.index') }}" class="px-4 py-2.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm font-medium"><i class="fas fa-times mr-1"></i> Reset</a>@endif
            </div>
        </form>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">No</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Kode</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Nama Alternatif</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Deskripsi</th>
                        <th class="text-center py-3 px-4 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($alternatifs as $alt)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3 px-4 text-gray-500">{{ ($alternatifs->currentPage() - 1) * $alternatifs->perPage() + $loop->iteration }}</td>
                            <td class="py-3 px-4"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">{{ $alt->kode_alternatif }}</span></td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $alt->nama_alternatif }}</td>
                            <td class="py-3 px-4 text-gray-500 max-w-xs truncate">{{ $alt->deskripsi ?? '-' }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('alternatif.edit', $alt) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-pen text-sm"></i></a>
                                    <form action="{{ route('alternatif.destroy', $alt) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus alternatif ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus"><i class="fas fa-trash text-sm"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-12 text-center text-gray-400"><i class="fas fa-inbox text-4xl mb-3"></i><p>Belum ada data alternatif</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($alternatifs->hasPages())<div class="px-4 py-3 border-t border-gray-200">{{ $alternatifs->links() }}</div>@endif
    </div>
</div>
@endsection
