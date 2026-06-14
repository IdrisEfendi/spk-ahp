<?php

namespace App\Exports;

use App\Models\Alternatif;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AlternatifExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Alternatif::orderBy('kode_alternatif')->get();
    }

    public function headings(): array
    {
        return ['No', 'Kode Alternatif', 'Nama Alternatif', 'Deskripsi'];
    }

    public function map($alternatif): array
    {
        return [
            $alternatif->id,
            $alternatif->kode_alternatif,
            $alternatif->nama_alternatif,
            $alternatif->deskripsi ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
