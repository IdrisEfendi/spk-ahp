<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilRanking;
use App\Models\Kriteria;
use App\Models\Perhitungan;
use App\Services\AhpService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KriteriaExport;
use App\Exports\AlternatifExport;
use App\Exports\PerhitunganExport;

class LaporanController extends Controller
{
    protected AhpService $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    public function kriteria()
    {
        $kriterias = Kriteria::orderBy('kode_kriteria')->get();
        return view('laporan.kriteria', compact('kriterias'));
    }

    public function alternatif()
    {
        $alternatifs = Alternatif::orderBy('kode_alternatif')->get();
        return view('laporan.alternatif', compact('alternatifs'));
    }

    public function perhitungan(int $id)
    {
        $data = $this->ahpService->getFullPerhitungan($id);
        return view('laporan.perhitungan', $data);
    }

    public function exportPdf(string $type, ?int $id = null)
    {
        if ($type === 'kriteria') {
            $kriterias = Kriteria::orderBy('kode_kriteria')->get();
            $pdf = Pdf::loadView('pdf.kriteria', compact('kriterias'))
                ->setPaper('a4', 'portrait');
            return $pdf->download('laporan-kriteria.pdf');
        } elseif ($type === 'alternatif') {
            $alternatifs = Alternatif::orderBy('kode_alternatif')->get();
            $pdf = Pdf::loadView('pdf.alternatif', compact('alternatifs'))
                ->setPaper('a4', 'portrait');
            return $pdf->download('laporan-alternatif.pdf');
        } elseif ($type === 'perhitungan' && $id) {
            $data = $this->ahpService->getFullPerhitungan($id);
            $pdf = Pdf::loadView('pdf.perhitungan', $data)
                ->setPaper('a4', 'landscape');
            return $pdf->download('laporan-perhitungan-' . $id . '.pdf');
        }

        return redirect()->back()->with('error', 'Jenis laporan tidak valid.');
    }

    public function exportExcel(string $type, ?int $id = null)
    {
        if ($type === 'kriteria') {
            return Excel::download(new KriteriaExport, 'laporan-kriteria.xlsx');
        } elseif ($type === 'alternatif') {
            return Excel::download(new AlternatifExport, 'laporan-alternatif.xlsx');
        } elseif ($type === 'perhitungan' && $id) {
            return Excel::download(new PerhitunganExport($id), 'laporan-perhitungan-' . $id . '.xlsx');
        }

        return redirect()->back()->with('error', 'Jenis laporan tidak valid.');
    }
}
