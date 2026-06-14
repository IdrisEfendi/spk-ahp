@extends('layouts.app')
@section('title', 'Tambah Alternatif')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><a href="{{ route('alternatif.index') }}" class="text-gray-500 hover:text-primary-600">Alternatif</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Tambah</span></li>
</ol></nav>
@endsection
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6"><i class="fas fa-plus-circle text-primary-600 mr-2"></i>Tambah Alternatif Baru</h2>
        <form action="{{ route('alternatif.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="kode_alternatif" class="block text-sm font-medium text-gray-700 mb-1">Kode Alternatif <span class="text-red-500">*</span></label>
                <input type="text" id="kode_alternatif" name="kode_alternatif" value="{{ old('kode_alternatif') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('kode_alternatif') border-red-500 @enderror" placeholder="Contoh: A1">
                @error('kode_alternatif') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="nama_alternatif" class="block text-sm font-medium text-gray-700 mb-1">Nama Alternatif <span class="text-red-500">*</span></label>
                <input type="text" id="nama_alternatif" name="nama_alternatif" value="{{ old('nama_alternatif') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('nama_alternatif') border-red-500 @enderror" placeholder="Contoh: Laptop A">
                @error('nama_alternatif') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('deskripsi') border-red-500 @enderror" placeholder="Deskripsi alternatif (opsional)">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('alternatif.index') }}" class="px-5 py-2.5 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium text-sm">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-semibold text-sm shadow-sm"><i class="fas fa-save mr-2"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
