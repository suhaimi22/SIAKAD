<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GradeRecapExport implements FromArray, ShouldAutoSize, WithStyles
{
    protected array $rows;

    public function __construct(array $rows)
    {
        $this->rows = $rows;
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function styles(Worksheet $sheet): array
    {
        // Tinggi baris judul dan header tabel.
        $sheet->getRowDimension(1)->setRowHeight(25);
        $sheet->getRowDimension(8)->setRowHeight(24);

        // Header tabel.
        $sheet->getStyle('A8:Z8')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF',
                ],
            ],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => [
                    'rgb' => '1E3A8A',
                ],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
                'wrapText' => true,
            ],
        ]);

        // Judul utama.
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => [
                    'rgb' => '1E3A8A',
                ],
            ],
        ]);

        // Label informasi.
        $sheet->getStyle('A2:A7')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
        ]);

        // Garis tabel.
        $lastRow = $sheet->getHighestRow();
        $lastColumn = $sheet->getHighestColumn();

        $sheet->getStyle("A8:{$lastColumn}{$lastRow}")
            ->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => 'thin',
                        'color' => [
                            'rgb' => 'D1D5DB',
                        ],
                    ],
                ],
                'alignment' => [
                    'vertical' => 'center',
                ],
            ]);

        // Rata tengah untuk nomor dan nilai.
        $sheet->getStyle("A9:A{$lastRow}")
            ->getAlignment()
            ->setHorizontal('center');

        $sheet->getStyle("D9:{$lastColumn}{$lastRow}")
            ->getAlignment()
            ->setHorizontal('center');

        return [];
    }
}
