@extends('layouts.app')
@section('title', 'Edit Perhitungan AHP')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><a href="{{ route('perhitungan.index') }}" class="text-gray-500 hover:text-primary-600">Perhitungan</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Edit</span></li>
</ol></nav>
@endsection
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6"><i class="fas fa-edit text-blue-600 mr-2"></i>Edit Perhitungan AHP</h2>
        <form action="{{ route('perhitungan.update', $perhitungan) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-6">
                <label for="nama_perhitungan" class="block text-sm font-medium text-gray-700 mb-1">Nama Perhitungan <span class="text-red-500">*</span></label>
                <input type="text" id="nama_perhitungan" name="nama_perhitungan" value="{{ old('nama_perhitungan', $perhitungan->nama_perhitungan) }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            </div>
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3"><i class="fas fa-table text-blue-600 mr-2"></i>Matriks Perbandingan Kriteria</h3>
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
                                    <td class="py-2 px-3 border border-gray-200 font-medium bg-gray-50">{{ $ki->kode_kriteria }}</td>
                                    @foreach($kriterias as $j => $kj)
                                        <td class="py-2 px-3 border border-gray-200 text-center">
                                            @if($i == $j)
                                                <span class="font-bold text-primary-600">1</span>
                                            @elseif($j > $i)
                                                <input type="number" name="matriks_{{ $ki->id }}_{{ $kj->id }}" min="1" max="9" step="0.01"
                                                    value="{{ $matriksValues[$ki->id][$kj->id] ?? 1 }}"
                                                    class="w-20 px-2 py-1 border border-gray-300 rounded text-center text-sm focus:ring-2 focus:ring-primary-500 matriks-input"
                                                    data-row="{{ $ki->id }}" data-col="{{ $kj->id }}">
                                            @else
                                                <input type="number" name="matriks_{{ $ki->id }}_{{ $kj->id }}" min="0.11" max="9" step="0.01"
                                                    value="{{ $matriksValues[$ki->id][$kj->id] ?? 1 }}"
                                                    class="w-20 px-2 py-1 border border-gray-300 rounded text-center text-sm focus:ring-2 focus:ring-primary-500 matriks-input"
                                                    data-row="{{ $ki->id }}" data-col="{{ $kj->id }}" readonly style="background-color: #f3f4f6;">
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('perhitungan.index') }}" class="px-5 py-2.5 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium text-sm">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold text-sm shadow-sm"><i class="fas fa-save mr-2"></i> Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.matriks-input').forEach(input => {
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
