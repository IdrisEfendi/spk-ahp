<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Perhitungan;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        $perhitungans = Perhitungan::latest()->paginate(10);
        return view('penilaian.index', compact('perhitungans'));
    }

    public function show(int $id)
    {
        $perhitungan = Perhitungan::findOrFail($id);
        $kriterias = Kriteria::orderBy('id')->get();
        $alternatifs = Alternatif::orderBy('id')->get();

        $penilaianData = [];
        foreach ($perhitungan->penilaians as $p) {
            $penilaianData[$p->alternatif_id][$p->kriteria_id] = $p->nilai;
        }

        return view('penilaian.show', compact('perhitungan', 'kriterias', 'alternatifs', 'penilaianData'));
    }

    public function store(Request $request, int $id)
    {
        $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'required|numeric|min:0|max:100',
        ], [
            'nilai.required' => 'Data penilaian wajib diisi.',
            'nilai.array' => 'Data penilaian harus berupa array.',
            'nilai.*.numeric' => 'Nilai penilaian harus berupa angka.',
            'nilai.*.min' => 'Nilai penilaian minimal 0.',
            'nilai.*.max' => 'Nilai penilaian maksimal 100.',
        ]);

        try {
            $perhitungan = Perhitungan::findOrFail($id);

            // Hapus data lama
            Penilaian::where('perhitungan_id', $perhitungan->id)->delete();

            $kriterias = Kriteria::orderBy('id')->get();
            $alternatifs = Alternatif::orderBy('id')->get();

            foreach ($alternatifs as $alternatif) {
                foreach ($kriterias as $kriteria) {
                    $key = 'nilai_' . $alternatif->id . '_' . $kriteria->id;
                    $nilai = $request->input($key, 0);

                    Penilaian::create([
                        'perhitungan_id' => $perhitungan->id,
                        'alternatif_id' => $alternatif->id,
                        'kriteria_id' => $kriteria->id,
                        'nilai' => $nilai,
                    ]);
                }
            }

            return redirect()->route('penilaian.show', $perhitungan->id)
                ->with('success', 'Data penilaian berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
        }
    }
}
