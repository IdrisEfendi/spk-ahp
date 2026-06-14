<?php

namespace App\Http\Controllers;

use App\Http\Requests\KriteriaRequest;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kriterias = Kriteria::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_kriteria', 'like', "%{$search}%")
                        ->orWhere('nama_kriteria', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode_kriteria')
            ->paginate(10)
            ->withQueryString();

        return view('kriteria.index', compact('kriterias', 'search'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(KriteriaRequest $request)
    {
        try {
            Kriteria::create($request->validated());
            return redirect()->route('kriteria.index')
                ->with('success', 'Kriteria berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kriteria: ' . $e->getMessage());
        }
    }

    public function show(Kriteria $kriteria)
    {
        return view('kriteria.show', compact('kriteria'));
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(KriteriaRequest $request, Kriteria $kriteria)
    {
        try {
            $kriteria->update($request->validated());
            return redirect()->route('kriteria.index')
                ->with('success', 'Kriteria berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kriteria: ' . $e->getMessage());
        }
    }

    public function destroy(Kriteria $kriteria)
    {
        try {
            $kriteria->delete();
            return redirect()->route('kriteria.index')
                ->with('success', 'Kriteria berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus kriteria: ' . $e->getMessage());
        }
    }
}
