<?php

namespace App\Exports;

use App\Models\HasilRanking;
use App\Models\Kriteria;
use App\Models\Perhitungan;
use App\Services\AhpService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PerhitunganExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected int $perhitunganId;
    protected AhpService $ahpService;

    public function __construct(int $perhitunganId)
    {
        $this->perhitunganId = $perhitunganId;
        $this->ahpService = new AhpService();
    }

    public function collection()
    {
        return HasilRanking::with('alternatif')
            ->where('perhitungan_id', $this->perhitunganId)
            ->orderBy('ranking')
            ->get();
    }

    public function headings(): array
    {
        return ['Ranking', 'Kode Alternatif', 'Nama Alternatif', 'Skor Akhir'];
    }

    public function map($ranking): array
    {
        return [
            $ranking->ranking,
            $ranking->alternatif->kode_alternatif,
            $ranking->alternatif->nama_alternatif,
            round($ranking->skor_akhir, 4),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
