<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlternatifRequest;
use App\Models\Alternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $alternatifs = Alternatif::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_alternatif', 'like', "%{$search}%")
                        ->orWhere('nama_alternatif', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_alternatif')
            ->paginate(10)
            ->withQueryString();

        return view('alternatif.index', compact('alternatifs', 'search'));
    }

    public function create()
    {
        return view('alternatif.create');
    }

    public function store(AlternatifRequest $request)
    {
        try {
            Alternatif::create($request->validated());
            return redirect()->route('alternatif.index')
                ->with('success', 'Alternatif berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan alternatif: ' . $e->getMessage());
        }
    }

    public function show(Alternatif $alternatif)
    {
        return view('alternatif.show', compact('alternatif'));
    }

    public function edit(Alternatif $alternatif)
    {
        return view('alternatif.edit', compact('alternatif'));
    }

    public function update(AlternatifRequest $request, Alternatif $alternatif)
    {
        try {
            $alternatif->update($request->validated());
            return redirect()->route('alternatif.index')
                ->with('success', 'Alternatif berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui alternatif: ' . $e->getMessage());
        }
    }

    public function destroy(Alternatif $alternatif)
    {
        try {
            $alternatif->delete();
            return redirect()->route('alternatif.index')
                ->with('success', 'Alternatif berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus alternatif: ' . $e->getMessage());
        }
    }
}
