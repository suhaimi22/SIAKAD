<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentTemplateExport implements FromArray, WithHeadings, WithStyles
{
    /**
     * Membuat template kosong untuk pengisian data siswa.
     */
    public function array(): array
    {
        return [];
    }

    /**
     * Menentukan nama kolom pada template Excel.
     */
    public function headings(): array
    {
        return [
            'NIS',
            'Nama',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'Alamat',
        ];
    }

    /**
     * Memberikan format pada baris judul kolom.
     */
    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);

        $sheet->getStyle('A1:E1')->getAlignment()
            ->setHorizontal('center');

        $sheet->getStyle('A1:E1')->getFill()
            ->setFillType('solid')
            ->getStartColor()
            ->setARGB('FFDCE6F1');

        $sheet->getColumnDimension('A')->setWidth(18);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(20);
        $sheet->getColumnDimension('E')->setWidth(35);

        $sheet->getStyle('A2:A1000')
            ->getNumberFormat()
            ->setFormatCode('@'); 

        // Menjaga NIS tetap terbaca sebagai teks agar angka nol di depan tidak hilang.
        $sheet->getStyle('A2:A1000')->getNumberFormat()->setFormatCode('@');

        // Mengatur format tanggal.
        $sheet->getStyle('D2:D1000')->getNumberFormat()->setFormatCode('yyyy-mm-dd');

        return [];
    }
}
