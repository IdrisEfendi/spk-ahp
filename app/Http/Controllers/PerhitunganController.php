<?php

namespace App\Http\Controllers;

use App\Http\Requests\PerhitunganRequest;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\MatriksPerbandingan;
use App\Models\Perhitungan;
use App\Services\AhpService;
use Illuminate\Http\Request;

class PerhitunganController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $perhitungans = Perhitungan::with('user')
            ->when($search, function ($query, $search) {
                $query->where('nama_perhitungan', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('perhitungan.index', compact('perhitungans', 'search'));
    }

    public function create()
    {
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();
        return view('perhitungan.create', compact('kriterias'));
    }

    public function store(PerhitunganRequest $request)
    {
        try {
            $perhitungan = Perhitungan::create([
                'nama_perhitungan' => $request->nama_perhitungan,
                'user_id' => auth()->id(),
            ]);

            $kriterias = Kriteria::orderBy('id')->get();
            $n = $kriterias->count();

            // Inisialisasi matriks perbandingan
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    if ($i === $j) {
                        $nilai = 1;
                    } else {
                        $nilai = null;
                        $inputKey = 'matriks_' . $kriterias[$i]->id . '_' . $kriterias[$j]->id;
                        $reverseKey = 'matriks_' . $kriterias[$j]->id . '_' . $kriterias[$i]->id;

                        if ($request->has($inputKey) && $request->input($inputKey) != '') {
                            $nilai = $request->input($inputKey);
                        } elseif ($request->has($reverseKey) && $request->input($reverseKey) != '' && $request->input($reverseKey) != 0) {
                            $nilai = 1 / $request->input($reverseKey);
                        }

                        if ($nilai === null) {
                            $nilai = 1;
                        }
                    }

                    MatriksPerbandingan::create([
                        'perhitungan_id' => $perhitungan->id,
                        'kriteria_a_id' => $kriterias[$i]->id,
                        'kriteria_b_id' => $kriterias[$j]->id,
                        'nilai' => $nilai,
                    ]);
                }
            }

            return redirect()->route('perhitungan.show', $perhitungan)
                ->with('success', 'Perhitungan berhasil dibuat.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membuat perhitungan: ' . $e->getMessage());
        }
    }

    public function show(Perhitungan $perhitungan)
    {
        $data = $this->ahpService->getFullPerhitungan($perhitungan->id);
        return view('perhitungan.show', $data);
    }

    public function edit(Perhitungan $perhitungan)
    {
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();
        $perhitungan->load('matriksPerbandingans');

        $matriksValues = [];
        foreach ($perhitungan->matriksPerbandingans as $mp) {
            $matriksValues[$mp->kriteria_a_id][$mp->kriteria_b_id] = $mp->nilai;
        }

        return view('perhitungan.edit', compact('perhitungan', 'kriterias', 'matriksValues'));
    }

    public function update(PerhitunganRequest $request, Perhitungan $perhitungan)
    {
        try {
            $perhitungan->update(['nama_perhitungan' => $request->nama_perhitungan]);

            $kriterias = Kriteria::orderBy('id')->get();
            $n = $kriterias->count();

            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    if ($i === $j) {
                        $nilai = 1;
                    } else {
                        $inputKey = 'matriks_' . $kriterias[$i]->id . '_' . $kriterias[$j]->id;
                        $reverseKey = 'matriks_' . $kriterias[$j]->id . '_' . $kriterias[$i]->id;

                        if ($request->has($inputKey) && $request->input($inputKey) != '') {
                            $nilai = $request->input($inputKey);
                        } elseif ($request->has($reverseKey) && $request->input($reverseKey) != '' && $request->input($reverseKey) != 0) {
                            $nilai = 1 / $request->input($reverseKey);
                        } else {
                            $nilai = 1;
                        }
                    }

                    MatriksPerbandingan::updateOrCreate(
                        [
                            'perhitungan_id' => $perhitungan->id,
                            'kriteria_a_id' => $kriterias[$i]->id,
                            'kriteria_b_id' => $kriterias[$j]->id,
                        ],
                        ['nilai' => $nilai]
                    );
                }
            }

            return redirect()->route('perhitungan.show', $perhitungan)
                ->with('success', 'Perhitungan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui perhitungan: ' . $e->getMessage());
        }
    }

    public function destroy(Perhitungan $perhitungan)
    {
        try {
            $perhitungan->delete();
            return redirect()->route('perhitungan.index')
                ->with('success', 'Perhitungan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus perhitungan: ' . $e->getMessage());
        }
    }
}
