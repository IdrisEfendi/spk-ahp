@extends('layouts.app')
@section('title', 'Sampah Kriteria')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Sampah Kriteria</span></li>
</ol></nav>
@endsection
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sampah Kriteria</h1>
            <p class="text-gray-500 mt-1">Kriteria yang telah dihapus. Anda dapat memulihkan atau menghapus permanen.</p>
        </div>
        <a href="{{ route('kriteria.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Data Aktif
        </a>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">No</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Kode</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Nama Kriteria</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-600">Dihapus Pada</th>
                        <th class="text-center py-3 px-4 font-semibold text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($kriterias as $k)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 text-gray-500">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">{{ $k->kode_kriteria }}</span></td>
                            <td class="py-3 px-4 font-medium text-gray-900">{{ $k->nama_kriteria }}</td>
                            <td class="py-3 px-4 text-gray-500">{{ $k->deleted_at->format('d M Y H:i') }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <form action="{{ route('kriteria.restore', $k->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700 transition font-medium"><i class="fas fa-undo mr-1"></i> Pulihkan</button>
                                    </form>
                                    <form action="{{ route('kriteria.force-delete', $k->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus permanen? Data tidak dapat dikembalikan.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-red-600 text-white text-xs rounded-lg hover:bg-red-700 transition font-medium"><i class="fas fa-trash mr-1"></i> Hapus Permanen</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-12 text-center text-gray-400"><i class="fas fa-trash-can text-4xl mb-3"></i><p>Sampah kosong</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kriterias->hasPages())<div class="px-4 py-3 border-t border-gray-200">{{ $kriterias->links() }}</div>@endif
    </div>
</div>
@endsection
