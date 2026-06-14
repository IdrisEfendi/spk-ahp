<?php

namespace App\Exports;

use App\Models\Kriteria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KriteriaExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Kriteria::orderBy('kode_kriteria')->get();
    }

    public function headings(): array
    {
        return ['No', 'Kode Kriteria', 'Nama Kriteria', 'Deskripsi', 'Bobot'];
    }

    public function map($kriteria): array
    {
        return [
            $kriteria->id,
            $kriteria->kode_kriteria,
            $kriteria->nama_kriteria,
            $kriteria->deskripsi ?? '-',
            $kriteria->bobot,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
