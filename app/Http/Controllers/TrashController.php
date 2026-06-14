<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TrashController extends Controller
{
    public function kriteriaIndex(Request $request)
    {
        $search = $request->input('search');
        $kriterias = Kriteria::onlyTrashed()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_kriteria', 'like', "%{$search}%")
                        ->orWhere('nama_kriteria', 'like', "%{$search}%");
                });
            })
            ->orderBy('deleted_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('trash.kriteria', compact('kriterias', 'search'));
    }

    public function kriteriaRestore(int $id)
    {
        try {
            Kriteria::onlyTrashed()->findOrFail($id)->restore();
            return redirect()->route('kriteria.trash')
                ->with('success', 'Kriteria berhasil dipulihkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memulihkan kriteria: ' . $e->getMessage());
        }
    }

    public function kriteriaForceDelete(int $id)
    {
        try {
            Kriteria::onlyTrashed()->findOrFail($id)->forceDelete();
            return redirect()->route('kriteria.trash')
                ->with('success', 'Kriteria berhasil dihapus permanen.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus kriteria: ' . $e->getMessage());
        }
    }

    public function alternatifIndex(Request $request)
    {
        $search = $request->input('search');
        $alternatifs = \App\Models\Alternatif::onlyTrashed()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_alternatif', 'like', "%{$search}%")
                        ->orWhere('nama_alternatif', 'like', "%{$search}%");
                });
            })
            ->orderBy('deleted_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('trash.alternatif', compact('alternatifs', 'search'));
    }

    public function alternatifRestore(int $id)
    {
        try {
            \App\Models\Alternatif::onlyTrashed()->findOrFail($id)->restore();
            return redirect()->route('alternatif.trash')
                ->with('success', 'Alternatif berhasil dipulihkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memulihkan alternatif: ' . $e->getMessage());
        }
    }

    public function alternatifForceDelete(int $id)
    {
        try {
            \App\Models\Alternatif::onlyTrashed()->findOrFail($id)->forceDelete();
            return redirect()->route('alternatif.trash')
                ->with('success', 'Alternatif berhasil dihapus permanen.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus alternatif: ' . $e->getMessage());
        }
    }
}
