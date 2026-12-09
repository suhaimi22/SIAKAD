<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class GradeRecapExport extends DefaultValueBinder implements
    FromArray,
    ShouldAutoSize,
    WithStyles,
    WithCustomValueBinder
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

    public function bindValue(Cell $cell, $value): bool
    {
        // Kolom B mulai baris 9 adalah kolom NIS.
        if ($cell->getColumn() === 'B' && $cell->getRow() >= 9) {
            $cell->setValueExplicit(
                (string) $value,
                DataType::TYPE_STRING
            );

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function styles(Worksheet $sheet): array
    {
        $lastColumn = $sheet->getHighestColumn();
        $lastRow = $sheet->getHighestRow();

        $sheet->getRowDimension(1)->setRowHeight(25);
        $sheet->getRowDimension(8)->setRowHeight(24);

        $sheet->getStyle("A8:{$lastColumn}8")->applyFromArray([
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

        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => [
                    'rgb' => '1E3A8A',
                ],
            ],
        ]);

        $sheet->getStyle('A2:A7')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
        ]);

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

        $sheet->getStyle("A9:A{$lastRow}")
            ->getAlignment()
            ->setHorizontal('center');

        $sheet->getStyle("D9:{$lastColumn}{$lastRow}")
            ->getAlignment()
            ->setHorizontal('center');

        return [];
    }
}
