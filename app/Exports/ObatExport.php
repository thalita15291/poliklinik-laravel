<?php

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ObatExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStrictNullComparison,
    ShouldAutoSize,
    WithTitle,
    WithColumnFormatting,
    WithStyles
{
    private int $rowNumber = 0;

    public function collection()
    {
        return Obat::all();
    }

    public function title(): string
    {
        return 'Data Obat';
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Kemasan',
            'Harga',
            'Stok',
        ];
    }

    public function map($obat): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $obat->nama_obat,
            filled($obat->kemasan) ? $obat->kemasan : '-',
            (int) $obat->harga,
            (int) ($obat->stok ?? 0),
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => '"Rp "#,##0',
            'E' => '0',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}