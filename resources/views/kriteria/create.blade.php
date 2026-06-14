@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-2 text-sm">
        <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><a href="{{ route('kriteria.index') }}" class="text-gray-500 hover:text-primary-600">Kriteria</a></li>
        <li><span class="text-gray-400">/</span></li>
        <li><span class="text-gray-900 font-medium">Tambah</span></li>
    </ol>
</nav>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">
            <i class="fas fa-plus-circle text-primary-600 mr-2"></i>Tambah Kriteria Baru
        </h2>

        <form action="{{ route('kriteria.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="kode_kriteria" class="block text-sm font-medium text-gray-700 mb-1">Kode Kriteria <span class="text-red-500">*</span></label>
                <input type="text" id="kode_kriteria" name="kode_kriteria" value="{{ old('kode_kriteria') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('kode_kriteria') border-red-500 @enderror"
                    placeholder="Contoh: C1">
                @error('kode_kriteria') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nama_kriteria" class="block text-sm font-medium text-gray-700 mb-1">Nama Kriteria <span class="text-red-500">*</span></label>
                <input type="text" id="nama_kriteria" name="nama_kriteria" value="{{ old('nama_kriteria') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('nama_kriteria') border-red-500 @enderror"
                    placeholder="Contoh: Harga">
                @error('nama_kriteria') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('deskripsi') border-red-500 @enderror"
                    placeholder="Deskripsi kriteria (opsional)">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="bobot" class="block text-sm font-medium text-gray-700 mb-1">Bobot</label>
                <input type="number" id="bobot" name="bobot" value="{{ old('bobot', '0') }}" step="0.0001" min="0" max="1"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('bobot') border-red-500 @enderror">
                <p class="mt-1 text-xs text-gray-500">Bobot akan dihitung otomatis melalui perhitungan AHP</p>
                @error('bobot') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('kriteria.index') }}" class="px-5 py-2.5 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium text-sm">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold text-sm shadow-sm">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
