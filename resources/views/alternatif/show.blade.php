@extends('layouts.app')
@section('title', 'Detail Alternatif')
@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb"><ol class="flex items-center space-x-2 text-sm">
    <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-primary-600">Dashboard</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><a href="{{ route('alternatif.index') }}" class="text-gray-500 hover:text-primary-600">Alternatif</a></li>
    <li><span class="text-gray-400">/</span></li>
    <li><span class="text-gray-900 font-medium">Detail</span></li>
</ol></nav>
@endsection
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6"><i class="fas fa-eye text-green-600 mr-2"></i>Detail Alternatif</h2>
        <dl class="space-y-4">
            <div class="flex"><dt class="w-40 text-sm font-medium text-gray-500">Kode</dt><dd class="text-sm text-gray-900 font-semibold">{{ $alternatif->kode_alternatif }}</dd></div>
            <div class="flex"><dt class="w-40 text-sm font-medium text-gray-500">Nama</dt><dd class="text-sm text-gray-900">{{ $alternatif->nama_alternatif }}</dd></div>
            <div class="flex"><dt class="w-40 text-sm font-medium text-gray-500">Deskripsi</dt><dd class="text-sm text-gray-900">{{ $alternatif->deskripsi ?? '-' }}</dd></div>
            <div class="flex"><dt class="w-40 text-sm font-medium text-gray-500">Dibuat</dt><dd class="text-sm text-gray-900">{{ $alternatif->created_at->format('d M Y H:i') }}</dd></div>
        </dl>
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
            <a href="{{ route('alternatif.edit', $alternatif) }}" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition"><i class="fas fa-edit mr-1"></i>Edit</a>
            <a href="{{ route('alternatif.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm rounded-lg hover:bg-gray-200 transition">Kembali</a>
        </div>
    </div>
</div>
@endsection
