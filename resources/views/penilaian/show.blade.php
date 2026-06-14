@extends('layouts.app')
@section('title', 'Penilaian Alternatif')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><a href="{{ route('perhitungan.index') }}" class="text-gray-500 hover:text-primary-600">Perhitungan</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Penilaian</span></li>
</ol></nav>
@endsection
@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Penilaian Alternatif</h1>
            <p class="text-gray-500 mt-1">{{ $perhitungan->nama_perhitungan }}</p>
        </div>
        <a href="{{ route('ranking.show', $perhitungan->id) }}" class="inline-flex items-center px-4 py-2.5 bg-yellow-500 text-white text-sm font-semibold rounded-lg hover:bg-yellow-600 transition shadow-sm">
            <i class="fas fa-trophy mr-2"></i> Lihat Ranking
        </a>
    </div>

    @if($kriterias->isEmpty() || $alternatifs->isEmpty())
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-3"></i>
            <p class="text-yellow-800 font-medium">Minimal harus ada 1 kriteria dan 1 alternatif untuk melakukan penilaian.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2"><i class="fas fa-pen-to-square text-blue-600 mr-2"></i>Input Nilai Alternatif</h3>
            <p class="text-sm text-gray-500 mb-4">Masukkan nilai untuk setiap alternatif terhadap setiap kriteria.</p>

            <form action="{{ route('penilaian.store', $perhitungan->id) }}" method="POST">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="py-3 px-3 border border-gray-200 text-left font-semibold text-gray-600">Alternatif</th>
                                @foreach($kriterias as $k)
                                    <th class="py-3 px-3 border border-gray-200 text-center font-semibold text-gray-600">{{ $k->kode_kriteria }}<br><span class="text-xs font-normal text-gray-500">{{ $k->nama_kriteria }}</span></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($alternatifs as $alt)
                                <tr class="hover:bg-gray-50">
                                    <td class="py-3 px-3 border border-gray-200 font-medium bg-gray-50">
                                        <span class="text-purple-700 font-semibold">{{ $alt->kode_alternatif }}</span>
                                        <span class="text-gray-600 ml-1">{{ $alt->nama_alternatif }}</span>
                                    </td>
                                    @foreach($kriterias as $k)
                                        <td class="py-3 px-3 border border-gray-200">
                                            <input type="number" name="nilai_{{ $alt->id }}_{{ $k->id }}"
                                                value="{{ $penilaianData[$alt->id][$k->id] ?? 0 }}"
                                                min="0" max="100" step="0.01"
                                                class="w-full px-2 py-1.5 border border-gray-300 rounded text-center text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                    <a href="{{ route('perhitungan.show', $perhitungan) }}" class="px-5 py-2.5 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium text-sm">Kembali</a>
                    <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold text-sm shadow-sm">
                        <i class="fas fa-save mr-2"></i> Simpan Penilaian
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
