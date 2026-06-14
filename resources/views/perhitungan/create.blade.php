@extends('layouts.app')
@section('title', 'Buat Perhitungan AHP')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><a href="{{ route('perhitungan.index') }}" class="text-gray-500 hover:text-primary-600">Perhitungan</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Buat Baru</span></li>
</ol></nav>
@endsection
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6"><i class="fas fa-calculator text-primary-600 mr-2"></i>Buat Perhitungan AHP Baru</h2>

        @if($kriterias->count() < 2)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-800 text-sm">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                Minimal 2 kriteria diperlukan untuk melakukan perhitungan AHP.
                <a href="{{ route('kriteria.create') }}" class="underline font-semibold">Tambah Kriteria</a>
            </div>
        @else
            <form action="{{ route('perhitungan.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="nama_perhitungan" class="block text-sm font-medium text-gray-700 mb-1">Nama Perhitungan <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_perhitungan" name="nama_perhitungan" value="{{ old('nama_perhitungan') }}" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('nama_perhitungan') border-red-500 @enderror"
                        placeholder="Contoh: Pemilihan Laptop Terbaik">
                    @error('nama_perhitungan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-table text-blue-600 mr-2"></i>Matriks Perbandingan Kriteria
                    </h3>
                    <p class="text-sm text-gray-500 mb-4">Bandingkan setiap pasangan kriteria menggunakan skala Saaty (1-9).</p>

                    {{-- Skala Saaty Reference --}}
                    <div class="bg-gray-50 rounded-lg p-4 mb-4 text-xs">
                        <p class="font-semibold text-gray-700 mb-2">Skala Saaty:</p>
                        <div class="grid grid-cols-3 gap-2">
                            <span>1 = Sama penting</span>
                            <span>3 = Sedikit lebih penting</span>
                            <span>5 = Lebih penting</span>
                            <span>7 = Sangat lebih penting</span>
                            <span>9 = Mutlak lebih penting</span>
                            <span>2,4,6,8 = Nilai antara</span>
                        </div>
                    </div>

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
                                @foreach($kriterias as $i => $ki)
                                    <tr>
                                        <td class="py-2 px-3 border border-gray-200 font-medium bg-gray-50">{{ $ki->kode_kriteria }} - {{ $ki->nama_kriteria }}</td>
                                        @foreach($kriterias as $j => $kj)
                                            <td class="py-2 px-3 border border-gray-200 text-center">
                                                @if($i == $j)
                                                    <span class="font-bold text-primary-600">1</span>
                                                @elseif($j > $i)
                                                    <input type="number" name="matriks_{{ $ki->id }}_{{ $kj->id }}" min="1" max="9" step="0.01"
                                                        value="{{ old('matriks_' . $ki->id . '_' . $kj->id, 1) }}"
                                                        class="w-20 px-2 py-1 border border-gray-300 rounded text-center text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 matriks-input"
                                                        data-row="{{ $ki->id }}" data-col="{{ $kj->id }}">
                                                @else
                                                    <input type="number" name="matriks_{{ $ki->id }}_{{ $kj->id }}" min="0.11" max="9" step="0.01"
                                                        value="{{ old('matriks_' . $ki->id . '_' . $kj->id, 1) }}"
                                                        class="w-20 px-2 py-1 border border-gray-300 rounded text-center text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 matriks-input"
                                                        data-row="{{ $ki->id }}" data-col="{{ $kj->id }}" readonly
                                                        style="background-color: #f3f4f6;">
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-2 text-xs text-gray-500"><i class="fas fa-info-circle mr-1"></i> Nilai di bawah diagonal (abu-abu) akan dihitung otomatis sebagai kebalikan (1/x).</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('perhitungan.index') }}" class="px-5 py-2.5 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium text-sm">Batal</a>
                    <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold text-sm shadow-sm">
                        <i class="fas fa-save mr-2"></i> Simpan & Hitung
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.matriks-input');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            const row = this.dataset.row;
            const col = this.dataset.col;
            const value = parseFloat(this.value) || 1;
            const reverseInput = document.querySelector(`.matriks-input[data-row="${col}"][data-col="${row}"]`);
            if (reverseInput && parseFloat(this.value) > 0) {
                reverseInput.value = (1 / value).toFixed(4);
            }
        });
    });
});
</script>
@endpush
